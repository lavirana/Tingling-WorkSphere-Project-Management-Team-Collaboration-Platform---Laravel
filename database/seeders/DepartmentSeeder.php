<?php

namespace Database\Seeders;
use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'IT Department',
                'description' => 'Software development and technical support',
                'is_active' => true,
            ],
            [
                'name' => 'HR Department',
                'description' => 'Human resource management',
                'is_active' => true,
            ],
            [
                'name' => 'Finance Department',
                'description' => 'Accounts and financial management',
                'is_active' => true,
            ],
            [
                'name' => 'Marketing Department',
                'description' => 'Marketing and brand management',
                'is_active' => true,
            ],
            [
                'name' => 'Sales Department',
                'description' => 'Sales and customer relationships',
                'is_active' => false,
            ],
        ];

        Department::insert($departments);
    }
}
