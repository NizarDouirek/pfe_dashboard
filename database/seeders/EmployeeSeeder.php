<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            [
                'name'     => 'Azzeddine Ramrami',
                'email'    => 'azzeddine.ramrami@yokamos.com',
                'status'   => 'active',
                'password' => Hash::make('ToorToor20@'),
                'role'     => 'superadmin',
                'company'  => 'Yokamos',
            ],
            [
                'name'     => 'Cliemt Glm',
                'email'    => 'client.glm@qokpit3d.io',
                'password' => Hash::make('ToorToor20@'),
                'role'     => 'admin_client',
                'company'  => 'GLM',
            ],
            [
                'name'     => 'Mohammed Haitami',
                'email'    => 'clientadmin@qokpit3d.io',
                'password' => Hash::make('ToorToor20@'),
                'role'     => 'user',
                'company'  => 'GLM',
            ],
            [
                'name'     => 'Kamal Elalami',
                'email'    => 'kamal.elalami@qokpit3d.io',
                'password' => Hash::make('ToorToor20@'),
                'role'     => 'user',
                'company'  => 'GLM',
            ],
        ];

        foreach ($employees as $employeeData) {
            Employee::updateOrCreate(
                ['email' => $employeeData['email']],
                $employeeData
            );
        }
    }
}