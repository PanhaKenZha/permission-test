<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class SystemSeeder extends Seeder
{
    /**
     * Seed accounts and reference data required to use the application.
     *
     * Existing records are updated by their unique key, so this seeder can
     * safely be run more than once.
     *
     * @return void
     */
    public function run()
    {
        $now = now();

        $adminId = $this->seedUser([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'email_verified_at' => $now,
            'password' => Hash::make('password'),
            'role' => 'admin',
            'divisi_id' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $headId = $this->seedUser([
            'name' => 'Head Employee',
            'email' => 'head@gmail.com',
            'email_verified_at' => $now,
            'password' => Hash::make('password'),
            'role' => 'head',
            'divisi_id' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        if (Schema::hasTable('employees')) {
            $this->updateOrInsert('employees', 'email', [
                'head_employee_id' => $headId ?: $adminId ?: 1,
                'name' => 'Demo Employee',
                'role' => 'employee',
                'email' => 'employee@gmail.com',
                'password' => Hash::make('password'),
                'divisi_id' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        if (Schema::hasTable('permission_types')) {
            foreach ([
                ['permission_type' => 'Sick Leave', 'time' => 60, 'point' => 1],
                ['permission_type' => 'Personal Leave', 'time' => 120, 'point' => 1],
                ['permission_type' => 'Annual Leave', 'time' => 480, 'point' => 1],
            ] as $permissionType) {
                $this->updateOrInsert('permission_types', 'permission_type', array_merge(
                    $permissionType,
                    ['divisi_id' => 1, 'created_at' => $now, 'updated_at' => $now]
                ));
            }
        }

    }

    /**
     * @param  array  $attributes
     * @return int|null
     */
    private function seedUser(array $attributes)
    {
        if (! Schema::hasTable('users')) {
            return null;
        }

        $this->updateOrInsert('users', 'email', $attributes);

        return DB::table('users')->where('email', $attributes['email'])->value('id');
    }

    /**
     * Remove attributes that do not exist in older database schemas.
     *
     * @param  string  $table
     * @param  string  $uniqueColumn
     * @param  array  $attributes
     * @return void
     */
    private function updateOrInsert($table, $uniqueColumn, array $attributes)
    {
        $columns = Schema::getColumnListing($table);
        $attributes = array_intersect_key($attributes, array_flip($columns));

        DB::table($table)->updateOrInsert(
            [$uniqueColumn => $attributes[$uniqueColumn]],
            $attributes
        );
    }
}
