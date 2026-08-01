<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DivisionSeeder extends Seeder
{
    public function run()
    {
        $now = now();

        foreach ([
            'Management',
            'Human Resources',
            'Finance',
            'Information Technology',
            'Operations',
        ] as $division) {
            DB::table('divisi')->updateOrInsert(
                ['name' => $division],
                ['created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}
