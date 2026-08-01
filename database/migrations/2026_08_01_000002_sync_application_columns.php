<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SyncApplicationColumns extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('admin')->after('password');
            }
            if (! Schema::hasColumn('users', 'divisi_id')) {
                $table->string('divisi_id')->default('1')->after('role');
            }
        });

        Schema::table('employees', function (Blueprint $table) {
            if (! Schema::hasColumn('employees', 'divisi_id')) {
                $table->string('divisi_id')->default('1')->after('role');
            }
        });

        Schema::table('permission_types', function (Blueprint $table) {
            if (! Schema::hasColumn('permission_types', 'point')) {
                $table->unsignedInteger('point')->default(0)->after('time');
            }
            if (! Schema::hasColumn('permission_types', 'divisi_id')) {
                $table->string('divisi_id')->default('1')->after('point');
            }
        });

        Schema::table('request_permissions', function (Blueprint $table) {
            if (! Schema::hasColumn('request_permissions', 'divisi_id')) {
                $table->string('divisi_id')->default('1')->after('employee_id');
            }
            if (! Schema::hasColumn('request_permissions', 'cek_employee')) {
                $table->unsignedTinyInteger('cek_employee')->default(0)->after('status');
            }
            if (! Schema::hasColumn('request_permissions', 'time_current')) {
                $table->integer('time_current')->default(0)->after('time_result');
            }
            if (! Schema::hasColumn('request_permissions', 'created_times')) {
                $table->timestamp('created_times')->nullable()->after('time_current');
            }
            if (! Schema::hasColumn('request_permissions', 'created_today')) {
                $table->date('created_today')->nullable()->after('created_times');
            }
        });
    }

    public function down()
    {
        Schema::table('request_permissions', function (Blueprint $table) {
            $table->dropColumn(['divisi_id', 'cek_employee', 'time_current', 'created_times', 'created_today']);
        });
        Schema::table('permission_types', function (Blueprint $table) {
            $table->dropColumn(['point', 'divisi_id']);
        });
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('divisi_id');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'divisi_id']);
        });
    }
}
