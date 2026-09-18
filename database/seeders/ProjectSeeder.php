<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'site' => 'Bhadla Solar Park',
                'name' => 'Bhadla 5MW Block A',
                'capacity_mw' => 5,
                'budget' => 185000000,
                'start_date' => '2026-04-01',
                'end_date' => '2026-12-31',
                'status' => 'active',
                'description' => 'Utility-scale ground mount at Bhadla Solar Park.',
                'supervisors' => [
                    'ravi.supervisor@royalmade.test',
                    'suresh.supervisor@royalmade.test',
                ],
            ],
            [
                'site' => 'Phalodi Plant',
                'name' => 'Phalodi 2MW Extension',
                'capacity_mw' => 2,
                'budget' => 72000000,
                'start_date' => '2026-08-01',
                'end_date' => '2027-03-31',
                'status' => 'draft',
                'description' => 'Draft extension block pending kickoff.',
                'supervisors' => [
                    'suresh.supervisor@royalmade.test',
                ],
            ],
            [
                'site' => 'Jaipur Rooftop Hub',
                'name' => 'Jaipur 0.5MW Rooftop',
                'capacity_mw' => 0.5,
                'budget' => 18500000,
                'start_date' => '2026-05-15',
                'end_date' => '2026-09-30',
                'status' => 'active',
                'description' => 'Industrial rooftop EPC at Sitapura.',
                'supervisors' => [
                    'suresh.supervisor@royalmade.test',
                ],
            ],
            [
                'site' => 'Udaipur Site',
                'name' => 'Udaipur 1MW Plant',
                'capacity_mw' => 1,
                'budget' => 38000000,
                'start_date' => '2026-02-01',
                'end_date' => '2026-10-15',
                'status' => 'on_hold',
                'description' => 'On hold pending client land clearance.',
                'supervisors' => [
                    'meena.supervisor@royalmade.test',
                ],
            ],
            [
                'site' => 'Kota Industrial Park',
                'name' => 'Kota 0.75MW Industrial',
                'capacity_mw' => 0.75,
                'budget' => 26500000,
                'start_date' => '2026-06-01',
                'end_date' => '2026-11-30',
                'status' => 'active',
                'description' => 'Industrial captive solar at Kota IPIA.',
                'supervisors' => [
                    'ravi.supervisor@royalmade.test',
                    'meena.supervisor@royalmade.test',
                ],
            ],
        ];

        foreach ($projects as $row) {
            $site = Site::query()->where('name', $row['site'])->first();
            if (! $site) {
                $this->command?->warn("Skipped project {$row['name']}: site {$row['site']} not found.");
                continue;
            }

            $existing = Project::query()
                ->where('site_id', $site->id)
                ->where('name', $row['name'])
                ->first();

            $project = Project::query()->updateOrCreate(
                ['name' => $row['name'], 'site_id' => $site->id],
                [
                    'site_id' => $site->id,
                    'name' => $row['name'],
                    'code' => Project::makeCode($site->name, $row['name'], $existing?->id),
                    'capacity_mw' => $row['capacity_mw'],
                    'budget' => $row['budget'],
                    'start_date' => $row['start_date'],
                    'end_date' => $row['end_date'],
                    'status' => $row['status'],
                    'description' => $row['description'],
                ]
            );

            $supervisorIds = User::query()
                ->where('user_type', 'supervisor')
                ->whereIn('email', $row['supervisors'])
                ->pluck('id')
                ->all();

            $project->supervisors()->sync($supervisorIds);
        }
    }
}
