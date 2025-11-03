<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('gate_passes', function (Blueprint $table) {
            $table->id();
            $table->date('gate_pass_date');
            $table->string('gate_pass_no')->unique();
            $table->enum('type', ['inward', 'outward']);
            $table->string('vehicle_no')->nullable();
            $table->string('driver_name')->nullable();
            $table->string('driver_cnic')->nullable();
            $table->dateTime('gate_in_time')->nullable();
            $table->dateTime('gate_out_time')->nullable();
            $table->integer(column: 'status')->default(1);
            $table->integer(column: 'gate_pass_status')->default(1);
            $table->text('description')->nullable();
            $table->string('created_by', 150);
            $table->date('created_date');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->integer('company_id');
            $table->integer('location_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gate_passes');
    }
};
