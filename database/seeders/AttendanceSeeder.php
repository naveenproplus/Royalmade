<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $sourceDir = public_path('admin_assets/assets/images/properties');
        Storage::disk('public')->makeDirectory('attendances');

        $rows = [
            [
                'email' => 'ravi.supervisor@royalmade.test',
                'project' => 'Bhadla 5MW Block A',
                'days_ago' => 0,
                'check_in_hour' => 9,
                'check_out_hour' => 18,
                'latitude' => 27.3966,
                'longitude' => 71.9503,
                'in_image' => 'p-1.jpg',
                'out_image' => 'p-2.jpg',
            ],
            [
                'email' => 'ravi.supervisor@royalmade.test',
                'project' => 'Kota 0.75MW Industrial',
                'days_ago' => 1,
                'check_in_hour' => 10,
                'check_out_hour' => 17,
                'latitude' => 25.2139,
                'longitude' => 75.8649,
                'in_image' => 'p-2.jpg',
                'out_image' => 'p-3.jpg',
            ],
            [
                'email' => 'suresh.supervisor@royalmade.test',
                'project' => 'Jaipur 0.5MW Rooftop',
                'days_ago' => 0,
                'check_in_hour' => 8,
                'check_out_hour' => 16,
                'latitude' => 26.7891,
                'longitude' => 75.8501,
                'in_image' => 'p-3.jpg',
                'out_image' => 'p-4.jpg',
            ],
            [
                'email' => 'suresh.supervisor@royalmade.test',
                'project' => 'Bhadla 5MW Block A',
                'days_ago' => 1,
                'check_in_hour' => 11,
                'check_out_hour' => 19,
                'latitude' => 26.9124,
                'longitude' => 75.7873,
                'in_image' => 'p-4.jpg',
                'out_image' => 'p-5.jpg',
            ],
            [
                'email' => 'meena.supervisor@royalmade.test',
                'project' => 'Kota 0.75MW Industrial',
                'days_ago' => 0,
                'check_in_hour' => 9,
                'check_out_hour' => null,
                'latitude' => 25.2140,
                'longitude' => 75.8650,
                'in_image' => 'p-5.jpg',
                'out_image' => null,
            ],
            [
                'email' => 'meena.supervisor@royalmade.test',
                'project' => 'Udaipur 1MW Plant',
                'days_ago' => 2,
                'check_in_hour' => 9,
                'check_out_hour' => 16,
                'latitude' => 24.5855,
                'longitude' => 73.7126,
                'in_image' => 'p-6.jpg',
                'out_image' => 'p-7.jpg',
            ],
            [
                'email' => 'ravi.supervisor@royalmade.test',
                'project' => 'Bhadla 5MW Block A',
                'days_ago' => 3,
                'check_in_hour' => 8,
                'check_out_hour' => 14,
                'latitude' => 26.2389,
                'longitude' => 73.0243,
                'in_image' => 'p-7.jpg',
                'out_image' => 'p-1.jpg',
            ],
        ];

        foreach ($rows as $row) {
            $supervisor = User::query()
                ->where('user_type', 'supervisor')
                ->where('email', $row['email'])
                ->first();
            $project = Project::query()->where('name', $row['project'])->first();

            if (! $supervisor || ! $project) {
                $this->command?->warn("Skipped attendance for {$row['email']} / {$row['project']}.");
                continue;
            }

            $date = now()->subDays($row['days_ago'])->toDateString();
            $inPath = $this->storeSelfie($sourceDir, $row['in_image'], $supervisor->id, $project->id, $date, 'in');
            $outPath = $row['out_image']
                ? $this->storeSelfie($sourceDir, $row['out_image'], $supervisor->id, $project->id, $date, 'out')
                : null;

            $checkInAt = now()->subDays($row['days_ago'])->setTime($row['check_in_hour'], 15);
            $checkOutAt = $row['check_out_hour'] !== null
                ? now()->subDays($row['days_ago'])->setTime($row['check_out_hour'], 10)
                : null;

            Attendance::query()->updateOrCreate(
                [
                    'user_id' => $supervisor->id,
                    'project_id' => $project->id,
                    'date' => $date,
                ],
                [
                    'check_in_at' => $checkInAt,
                    'check_in_selfie_path' => $inPath,
                    'check_in_latitude' => $row['latitude'],
                    'check_in_longitude' => $row['longitude'],
                    'check_out_at' => $checkOutAt,
                    'check_out_selfie_path' => $outPath,
                    'check_out_latitude' => $checkOutAt ? $row['latitude'] : null,
                    'check_out_longitude' => $checkOutAt ? $row['longitude'] : null,
                ]
            );
        }
    }

    private function storeSelfie(string $sourceDir, string $image, int $userId, int $projectId, string $date, string $punch): string
    {
        $source = $sourceDir.DIRECTORY_SEPARATOR.$image;
        $filename = 'attendances/seed-'.$punch.'-'.$userId.'-'.$projectId.'-'.$date.'.jpg';

        if (File::exists($source)) {
            Storage::disk('public')->put($filename, File::get($source));
        }

        return $filename;
    }
}
