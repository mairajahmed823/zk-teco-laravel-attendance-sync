<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('attendance_logs', function (Blueprint $table) {
            $table->id();
            $table->string('emp_code')->nullable();   // USERID / PIN from device
            $table->string('user_db_id')->nullable(); // optional link to your users table
            $table->timestamp('check_time')->nullable();
            $table->tinyInteger('check_type')->nullable(); // check-in/out code
            $table->integer('verify_code')->nullable();
            $table->integer('sensor_id')->nullable();
            $table->json('raw')->nullable(); // store raw device row for debugging
            $table->timestamps();

            $table->unique(['emp_code', 'check_time'], 'uniq_emp_time');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_logs');
    }
};
