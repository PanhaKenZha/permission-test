<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnnouncementSeeder extends Seeder
{
    public function run()
    {
        DB::table('announcements')->updateOrInsert(
            ['pengumuman' => 'Welcome to the Permission Management System.'],
            [
                'divisi_id' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
