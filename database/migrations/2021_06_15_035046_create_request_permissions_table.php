<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequestPermissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('request_permissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('permission_type_id');
            $table->unsignedBigInteger('head_employee_id');
            $table->unsignedBigInteger('employee_id');
            $table->string('status');
            $table->timestamp('time_permission')->nullable();
            $table->timestamp('time_result')->nullable();
            $table->string('status_permission');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('request_permissions');
    }
}
