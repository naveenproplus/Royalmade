<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Site;
use Illuminate\Database\Seeder;

class SiteSeeder extends Seeder
{
    use ResolvesAddress;

    public function run(): void
    {
        $sites = [
            [
                'client' => 'Rajasthan Energy Corp',
                'name' => 'Bhadla Solar Park',
                'address' => 'Bhadla, Phalodi, Jodhpur',
                'state' => 'Rajasthan',
                'district' => 'Jodhpur',
                'latitude' => 27.3965,
                'longitude' => 71.9502,
            ],
            [
                'client' => 'Rajasthan Energy Corp',
                'name' => 'Phalodi Plant',
                'address' => 'Phalodi, Jodhpur district',
                'state' => 'Rajasthan',
                'district' => 'Jodhpur',
                'latitude' => 27.1310,
                'longitude' => 72.3680,
            ],
            [
                'client' => 'GreenVolt Industries',
                'name' => 'Jaipur Rooftop Hub',
                'address' => 'Sitapura Industrial Area, Jaipur',
                'state' => 'Rajasthan',
                'district' => 'Jaipur',
                'latitude' => 26.7890,
                'longitude' => 75.8500,
            ],
            [
                'client' => 'Sunrise Power Ltd',
                'name' => 'Udaipur Site',
                'address' => 'Debari, Udaipur',
                'state' => 'Rajasthan',
                'district' => 'Udaipur',
                'latitude' => 24.5854,
                'longitude' => 73.7125,
            ],
            [
                'client' => 'Sunrise Power Ltd',
                'name' => 'Kota Industrial Park',
                'address' => 'Indraprastha Industrial Area, Kota',
                'state' => 'Rajasthan',
                'district' => 'Kota',
                'latitude' => 25.2138,
                'longitude' => 75.8648,
            ],
        ];

        foreach ($sites as $row) {
            $client = Client::query()->where('name', $row['client'])->first();
            if (! $client) {
                $this->command?->warn("Skipped site {$row['name']}: client {$row['client']} not found.");
                continue;
            }

            $address = $this->addressFor($row['state'], $row['district']);

            Site::query()->updateOrCreate(
                [
                    'client_id' => $client->id,
                    'name' => $row['name'],
                ],
                array_merge($address, [
                    'address' => $row['address'],
                    'latitude' => $row['latitude'],
                    'longitude' => $row['longitude'],
                    'is_active' => true,
                ])
            );
        }
    }
}
