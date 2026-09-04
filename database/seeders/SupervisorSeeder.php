<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class SupervisorSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::firstOrCreate([
            'name' => 'Project Supervisor',
            'guard_name' => 'web',
        ]);

        $password = 'Supervisor@123';
        $password1 = (env('ENCRYPTION_KEY') && env('ENCRYPTION_IV'))
            ? EncryptDecrypt('encrypt', $password)
            : null;

        $supervisors = [
            [
                'name' => 'Ravi Kumar',
                'email' => 'ravi.supervisor@royalmade.test',
                'mobile' => '9000000001',
                'gender' => 'Male',
                'address' => 'Jodhpur, Rajasthan',
            ],
            [
                'name' => 'Suresh Singh',
                'email' => 'suresh.supervisor@royalmade.test',
                'mobile' => '9000000002',
                'gender' => 'Male',
                'address' => 'Jaipur, Rajasthan',
            ],
            [
                'name' => 'Meena Yadav',
                'email' => 'meena.supervisor@royalmade.test',
                'mobile' => '9000000003',
                'gender' => 'Female',
                'address' => 'Udaipur, Rajasthan',
            ],
        ];

        foreach ($supervisors as $row) {
            $user = User::query()->updateOrCreate(
                ['email' => $row['email']],
                [
                    'name' => $row['name'],
                    'mobile' => $row['mobile'],
                    'gender' => $row['gender'],
                    'address' => $row['address'],
                    'user_type' => 'supervisor',
                    'password' => $password,
                    'password1' => $password1,
                    'is_active' => 1,
                ]
            );

            $user->syncRoles([$role->name]);
        }
    }
}
