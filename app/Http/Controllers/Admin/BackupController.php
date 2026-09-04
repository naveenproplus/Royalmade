<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\Process\Process;
use ZipArchive;

class BackupController extends Controller
{
    /**
     * Download a zip containing the database dump and storage/app/public files.
     */
    public function download(\Illuminate\Http\Request $request): BinaryFileResponse|RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $this->authorize('View Backups');

        @set_time_limit(0);
        ignore_user_abort(true);

        try {
            if (! class_exists(ZipArchive::class)) {
                throw new \RuntimeException('ZipArchive extension is not enabled.');
            }

            $timestamp = now()->format('Ymd_His');
            $tempDir = storage_path('app/backups-temp');
            File::ensureDirectoryExists($tempDir);

            $dbDumpPath = $tempDir.DIRECTORY_SEPARATOR."database_{$timestamp}.sql";
            $zipPath = $tempDir.DIRECTORY_SEPARATOR."backup_{$timestamp}.zip";

            $this->createDatabaseDump($dbDumpPath);
            $this->createBackupZip($zipPath, $dbDumpPath);

            return response()->download($zipPath, "backup_{$timestamp}.zip")->deleteFileAfterSend(true);
        } catch (\Throwable $e) {
            Log::error('[BackupController@download] '.$e->getMessage(), ['exception' => $e]);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'Backup failed: '.$e->getMessage(),
                ], 500);
            }

            return back()->with('error', 'Backup failed: '.$e->getMessage());
        }
    }

    private function createDatabaseDump(string $dumpPath): void
    {
        $connection = config('database.default');
        $driver = config("database.connections.{$connection}.driver");

        if ($driver === 'mysql') {
            $this->dumpMysql($dumpPath, (array) config("database.connections.{$connection}"));

            return;
        }

        if ($driver === 'sqlite') {
            $sqlitePath = (string) config("database.connections.{$connection}.database");

            if (! File::exists($sqlitePath)) {
                throw new \RuntimeException('SQLite database file not found.');
            }

            File::copy($sqlitePath, $dumpPath);

            return;
        }

        throw new \RuntimeException("Backup for database driver '{$driver}' is not supported.");
    }

    private function dumpMysql(string $dumpPath, array $config): void
    {
        $host = (string) ($config['host'] ?? '127.0.0.1');
        $port = (string) ($config['port'] ?? '3306');
        $database = (string) ($config['database'] ?? '');
        $username = (string) ($config['username'] ?? '');
        $password = (string) ($config['password'] ?? '');

        if ($database === '' || $username === '') {
            throw new \RuntimeException('Database credentials are incomplete.');
        }

        try {
            $mysqldump = $this->resolveMysqldumpPath();

            $process = new Process([
                $mysqldump,
                '--host='.$host,
                '--port='.$port,
                '--user='.$username,
                '--password='.$password,
                '--protocol=TCP',
                '--single-transaction',
                '--quick',
                '--routines',
                '--triggers',
                '--result-file='.$dumpPath,
                $database,
            ]);

            $process->setTimeout(300);
            $process->run();

            if ($process->isSuccessful() && File::exists($dumpPath) && File::size($dumpPath) > 0) {
                return;
            }

            $error = trim($process->getErrorOutput() ?: $process->getOutput());
            Log::warning('[BackupController] mysqldump failed, using PHP fallback.', [
                'error' => $error,
            ]);
        } catch (\Throwable $e) {
            Log::warning('[BackupController] mysqldump unavailable, using PHP fallback.', [
                'error' => $e->getMessage(),
            ]);
        }

        if (File::exists($dumpPath)) {
            File::delete($dumpPath);
        }

        $this->dumpMysqlWithPhp($dumpPath, $database);
    }

    /**
     * Dump MySQL via Laravel's DB connection (avoids mysqldump TCP/socket issues on Windows).
     */
    private function dumpMysqlWithPhp(string $dumpPath, string $database): void
    {
        $handle = fopen($dumpPath, 'wb');
        if ($handle === false) {
            throw new \RuntimeException('Unable to create database dump file.');
        }

        try {
            fwrite($handle, "-- Scaffold PHP database dump\n");
            fwrite($handle, '-- Database: '.$database."\n");
            fwrite($handle, '-- Generated at: '.now()->toDateTimeString()."\n\n");
            fwrite($handle, "SET NAMES utf8mb4;\n");
            fwrite($handle, "SET FOREIGN_KEY_CHECKS=0;\n\n");

            $tables = collect(DB::select('SHOW FULL TABLES WHERE Table_type = \'BASE TABLE\''))
                ->map(function ($row) {
                    $values = array_values((array) $row);

                    return (string) ($values[0] ?? '');
                })
                ->filter()
                ->values();

            foreach ($tables as $table) {
                $create = DB::selectOne('SHOW CREATE TABLE `'.$table.'`');
                $createArray = (array) $create;
                $createSql = null;

                foreach ($createArray as $value) {
                    if (is_string($value) && str_starts_with($value, 'CREATE ')) {
                        $createSql = $value;
                        break;
                    }
                }

                if (! $createSql) {
                    throw new \RuntimeException("Unable to read CREATE statement for table [{$table}].");
                }

                fwrite($handle, "-- Table structure for `{$table}`\n");
                fwrite($handle, "DROP TABLE IF EXISTS `{$table}`;\n");
                fwrite($handle, $createSql.";\n\n");
                fwrite($handle, "-- Dumping data for `{$table}`\n");

                DB::table($table)->orderByRaw('1')->chunk(500, function ($rows) use ($handle, $table) {
                    foreach ($rows as $row) {
                        $values = [];
                        foreach ((array) $row as $value) {
                            if (is_null($value)) {
                                $values[] = 'NULL';
                            } elseif (is_int($value) || is_float($value)) {
                                $values[] = (string) $value;
                            } else {
                                $values[] = "'".str_replace(
                                    ["\\", "\0", "\n", "\r", "'", '"', "\x1a"],
                                    ['\\\\', '\\0', '\\n', '\\r', "\\'", '\\"', '\\Z'],
                                    (string) $value
                                )."'";
                            }
                        }

                        fwrite(
                            $handle,
                            'INSERT INTO `'.$table.'` VALUES ('.implode(',', $values).");\n"
                        );
                    }
                });

                fwrite($handle, "\n");
            }

            fwrite($handle, "SET FOREIGN_KEY_CHECKS=1;\n");
        } finally {
            fclose($handle);
        }

        if (! File::exists($dumpPath) || File::size($dumpPath) === 0) {
            throw new \RuntimeException('Database dump failed: empty dump file.');
        }
    }

    /**
     * Resolve mysqldump executable path (supports XAMPP on any drive).
     */
    private function resolveMysqldumpPath(): string
    {
        $configured = env('MYSQL_DUMP_PATH');
        if ($configured && File::exists($configured)) {
            return $configured;
        }

        $candidates = ['mysqldump'];

        if (defined('PHP_BINARY') && PHP_BINARY) {
            $xamppRoot = dirname(dirname(PHP_BINARY));
            $candidates[] = $xamppRoot.DIRECTORY_SEPARATOR.'mysql'.DIRECTORY_SEPARATOR.'bin'.DIRECTORY_SEPARATOR.'mysqldump.exe';
            $candidates[] = $xamppRoot.DIRECTORY_SEPARATOR.'mysql'.DIRECTORY_SEPARATOR.'bin'.DIRECTORY_SEPARATOR.'mysqldump';
        }

        $candidates = array_merge($candidates, [
            'D:\\xampp\\mysql\\bin\\mysqldump.exe',
            'C:\\xampp\\mysql\\bin\\mysqldump.exe',
        ]);

        foreach (array_unique($candidates) as $candidate) {
            $probe = new Process([$candidate, '--version']);
            $probe->run();

            if ($probe->isSuccessful()) {
                return $candidate;
            }
        }

        throw new \RuntimeException('mysqldump command not found. Set MYSQL_DUMP_PATH in your .env file.');
    }

    private function createBackupZip(string $zipPath, string $dbDumpPath): void
    {
        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Unable to create backup zip.');
        }

        $zip->addFile($dbDumpPath, 'database/database.sql');

        $storagePublicRoot = storage_path('app/public');
        if (is_dir($storagePublicRoot)) {
            $files = File::allFiles($storagePublicRoot);
            foreach ($files as $file) {
                $absolutePath = $file->getRealPath();
                if (! $absolutePath) {
                    continue;
                }

                $relativePath = ltrim(str_replace($storagePublicRoot, '', $absolutePath), DIRECTORY_SEPARATOR);
                $zip->addFile($absolutePath, 'storage/public/'.$relativePath);
            }
        }

        $zip->close();

        File::delete($dbDumpPath);
    }
}
