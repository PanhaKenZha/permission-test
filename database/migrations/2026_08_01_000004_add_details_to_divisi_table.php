<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDetailsToDivisiTable extends Migration
{
    public function up()
    {
        Schema::table('divisi', function (Blueprint $table) {
            if (! Schema::hasColumn('divisi', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('name');
            }
            if (! Schema::hasColumn('divisi', 'head_user_id')) {
                $table->unsignedBigInteger('head_user_id')->nullable()->after('is_active');
            }
            if (! Schema::hasColumn('divisi', 'description')) {
                $table->text('description')->nullable()->after('head_user_id');
            }
        });
    }

    public function down()
    {
        Schema::table('divisi', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'head_user_id', 'description']);
        });
    }
}
