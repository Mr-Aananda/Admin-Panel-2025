<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            'Administration',
            'Merchandising',
            'Planning',
            'Cutting',
            'Sewing',
            'Finishing',
            'Quality Control',
            'Accounts & Finance',
            'HR & Compliance',
            'IT Department',
            'Store',
            'Maintenance',
            'Sample Section'
        ];

        foreach ($departments as $name) {
            DB::table('departments')->insert([
                'name' => $name,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}
