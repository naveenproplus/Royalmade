<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class AddressDataSeeder extends Seeder
{
    private const CHUNK_SIZE = 500;

    public function run(): void
    {
        $path = database_path('sql_files');
        $tablesToRun = ['states', 'districts', 'pincodes', 'cities'];

        DB::connection()->disableQueryLog();
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        foreach ($tablesToRun as $table) {
            $table = strtolower($table);
            $file = "{$path}/{$table}.sql";

            if (! file_exists($file)) {
                $this->command?->warn("Skipped: {$table}.sql (file not found)");
                continue;
            }

            if (! Schema::hasTable($table)) {
                $this->command?->warn("Skipped: {$table} (table does not exist)");
                continue;
            }

            if (DB::table($table)->count() > 0) {
                $this->command?->warn("Skipped: {$table} (already has data)");
                continue;
            }

            $this->executeSqlFile($file);
            $this->command?->info("Executed: {$table}.sql");
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    private function executeSqlFile(string $file): void
    {
        $sql = File::get($file);

        if (strlen($sql) < 400000) {
            DB::unprepared($sql);

            return;
        }

        $this->executeChunkedInsert($sql);
    }

    private function executeChunkedInsert(string $sql): void
    {
        $lines = preg_split("/\r\n|\n|\r/", $sql) ?: [];
        $header = '';
        $rows = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            if (str_starts_with(strtoupper($line), 'INSERT INTO')) {
                $header = rtrim($line, " \t;");
                continue;
            }

            $row = rtrim($line, ',;');
            if ($row !== '') {
                $rows[] = $row;
            }
        }

        if ($header === '' || $rows === []) {
            DB::unprepared($sql);

            return;
        }

        foreach (array_chunk($rows, self::CHUNK_SIZE) as $chunk) {
            DB::unprepared($header.' '.implode(',', $chunk).';');
        }
    }
}
