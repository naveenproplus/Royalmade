<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            [
                'name' => 'Rajasthan Energy Corp',
                'contact_person' => 'Amit Sharma',
                'email' => 'amit@rajenergy.example',
                'mobile' => '9811111111',
                'gstin' => '08AABCR1234A1Z5',
                'address' => 'C-Scheme, Jaipur, Rajasthan',
                'is_active' => true,
            ],
            [
                'name' => 'GreenVolt Industries',
                'contact_person' => 'Priya Mehta',
                'email' => 'priya@greenvolt.example',
                'mobile' => '9822222222',
                'gstin' => '08AABCG5678B1Z2',
                'address' => 'Sitapura Industrial Area, Jaipur',
                'is_active' => true,
            ],
            [
                'name' => 'Sunrise Power Ltd',
                'contact_person' => 'Rahul Jain',
                'email' => 'rahul@sunrisepower.example',
                'mobile' => '9833333333',
                'gstin' => '08AABCS9012C1Z8',
                'address' => 'Madhuban, Udaipur, Rajasthan',
                'is_active' => true,
            ],
        ];

        foreach ($clients as $client) {
            Client::query()->updateOrCreate(
                ['name' => $client['name']],
                $client
            );
        }
    }
}
