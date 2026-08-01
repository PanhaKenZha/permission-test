<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotificationTable extends Migration
{
    public function up()
    {
        Schema::create('notification', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->unsignedTinyInteger('read_at')->default(1)->index();
            $table->string('divisi_id')->nullable()->index();
            $table->unsignedBigInteger('employee_id')->nullable()->index();
            $table->date('created_today')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notification');
    }
}
