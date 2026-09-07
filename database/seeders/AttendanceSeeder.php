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
                'code' => 'PRJ-BDL-5MW',
                'days_ago' => 0,
                'status' => 'present',
                'latitude' => 27.3966,
                'longitude' => 71.9503,
                'image' => 'p-1.jpg',
                'hour' => 9,
            ],
            [
                'email' => 'ravi.supervisor@royalmade.test',
                'code' => 'PRJ-KTA-750',
                'days_ago' => 1,
                'status' => 'present',
                'latitude' => 25.2139,
                'longitude' => 75.8649,
                'image' => 'p-2.jpg',
                'hour' => 10,
            ],
            [
                'email' => 'suresh.supervisor@royalmade.test',
                'code' => 'PRJ-JPR-500',
                'days_ago' => 0,
                'status' => 'present',
                'latitude' => 26.7891,
                'longitude' => 75.8501,
                'image' => 'p-3.jpg',
                'hour' => 8,
            ],
            [
                'email' => 'suresh.supervisor@royalmade.test',
                'code' => 'PRJ-BDL-5MW',
                'days_ago' => 1,
                'status' => 'present',
                'latitude' => 26.9124,
                'longitude' => 75.7873,
                'image' => 'p-4.jpg',
                'hour' => 11,
            ],
            [
                'email' => 'meena.supervisor@royalmade.test',
                'code' => 'PRJ-KTA-750',
                'days_ago' => 0,
                'status' => 'absent',
                'latitude' => 25.2140,
                'longitude' => 75.8650,
                'image' => 'p-5.jpg',
                'hour' => 9,
            ],
            [
                'email' => 'meena.supervisor@royalmade.test',
                'code' => 'PRJ-UDR-1MW',
                'days_ago' => 2,
                'status' => 'present',
                'latitude' => 24.5855,
                'longitude' => 73.7126,
                'image' => 'p-6.jpg',
                'hour' => 16,
            ],
            [
                'email' => 'ravi.supervisor@royalmade.test',
                'code' => 'PRJ-BDL-5MW',
                'days_ago' => 3,
                'status' => 'present',
                'latitude' => 26.2389,
                'longitude' => 73.0243,
                'image' => 'p-7.jpg',
                'hour' => 14,
            ],
        ];

        foreach ($rows as $row) {
            $supervisor = User::query()
                ->where('user_type', 'supervisor')
                ->where('email', $row['email'])
                ->first();
            $project = Project::query()->where('code', $row['code'])->first();

            if (! $supervisor || ! $project) {
                $this->command?->warn("Skipped attendance for {$row['email']} / {$row['code']}.");
                continue;
            }

            $date = now()->subDays($row['days_ago'])->toDateString();
            $selfiePath = $this->storeSelfie($sourceDir, $row['image'], $supervisor->id, $project->id, $date);

            Attendance::query()->updateOrCreate(
                [
                    'user_id' => $supervisor->id,
                    'project_id' => $project->id,
                    'date' => $date,
                ],
                [
                    'status' => $row['status'],
                    'selfie_path' => $selfiePath,
                    'latitude' => $row['latitude'],
                    'longitude' => $row['longitude'],
                    'marked_at' => now()->subDays($row['days_ago'])->setTime($row['hour'], 15),
                ]
            );
        }
    }

    private function storeSelfie(string $sourceDir, string $image, int $userId, int $projectId, string $date): string
    {
        $source = $sourceDir.DIRECTORY_SEPARATOR.$image;
        $filename = 'attendances/seed-'.$userId.'-'.$projectId.'-'.$date.'.jpg';

        if (File::exists($source)) {
            Storage::disk('public')->put($filename, File::get($source));
        }

        return $filename;
    }
}
