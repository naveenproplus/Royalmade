<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            ['model' => 'Roles', 'permissions' => ['View', 'Create', 'Edit', 'Delete', 'Restore', 'Export']],
            ['model' => 'Users', 'permissions' => ['View', 'Create', 'Edit', 'Delete', 'Restore', 'Export', 'Password']],
            ['model' => 'Clients', 'permissions' => ['View', 'Create', 'Edit', 'Delete', 'Restore', 'Export']],
            ['model' => 'Sites', 'permissions' => ['View', 'Create', 'Edit', 'Delete', 'Restore', 'Export']],
            ['model' => 'Projects', 'permissions' => ['View', 'Create', 'Edit', 'Delete', 'Restore', 'Export']],
            ['model' => 'Supervisors', 'permissions' => ['View', 'Create', 'Edit', 'Delete', 'Restore', 'Export', 'Password']],
            ['model' => 'Attendance', 'permissions' => ['View', 'Export']],
            ['model' => 'Action Logs', 'permissions' => ['View', 'Export']],
            ['model' => 'Settings', 'permissions' => ['View', 'Edit']],
            ['model' => 'Backups', 'permissions' => ['View']],
        ];

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        foreach ($modules as $module) {
            foreach ($module['permissions'] as $permission) {
                $permissionName = $permission.' '.$module['model'];

                if (! Permission::where('name', $permissionName)->exists()) {
                    Permission::create([
                        'name' => $permissionName,
                        'guard_name' => 'web',
                    ]);
                }
            }
        }

        $roleName = 'Admin Developing-Team';
        $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        $permissions = Permission::all();
        $role->syncPermissions($permissions);

        $devTeamRoleId = Role::where('name', $roleName)->first()->id;
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $superAdminRole->syncPermissions($permissions);
        $superAdminRoleId = $superAdminRole->id;

        $officePermissions = Permission::query()
            ->where(function ($query) {
                foreach (['Clients', 'Sites', 'Projects', 'Supervisors', 'Attendance'] as $model) {
                    $query->orWhere('name', 'like', '% '.$model);
                }
            })
            ->get();

        $officeRole = Role::firstOrCreate(['name' => 'Office Employee', 'guard_name' => 'web']);
        $officeRole->syncPermissions($officePermissions);

        Role::firstOrCreate(['name' => 'Project Supervisor', 'guard_name' => 'web']);

        $defaultPassword = env('DEFAULT_ADMIN_PASSWORD', 'proplus1234$');
        $password1 = $this->encryptPasswordForStorage($defaultPassword);

        $users = [
            [
                "name" => 'Naveen',
                "email" => 'navinproplus222@gmail.com',
                'mobile' => '8888888888',
                "user_type" => 'admin',
                'password' => Hash::make($defaultPassword),
                'role_id' => $devTeamRoleId,
                "is_show"=> 0,
            ],
            [
                "name" => 'Super Admin',
                "email" => 'admin@gmail.com',
                'mobile' => '7777777777',
                "user_type" => 'admin',
                "password" => Hash::make('admin@123'),
                'password1' => $password1,
                'role_id' => $superAdminRoleId,
            ]
        ];

        foreach ($users as $data) {
            $user = User::updateOrCreate(['mobile' => $data['mobile']], $data);

            if (($data['user_type'] ?? null) === 'admin') {
                $user->assignRole($data['role_id']);
            }
        }
    }

    private function encryptPasswordForStorage(string $password): ?string
    {
        if (! env('ENCRYPTION_KEY') || ! env('ENCRYPTION_IV')) {
            return null;
        }

        return EncryptDecrypt('encrypt', $password);
    }
}
