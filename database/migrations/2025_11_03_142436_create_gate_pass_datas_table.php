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
        Schema::create('gate_pass_datas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger(column: 'gate_pass_id');
            $table->unsignedBigInteger(column: 'po_id');
            $table->string('created_by', 150);
            $table->integer(column: 'status')->default(1);
            $table->date('created_date');
         
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gate_pass_datas');
    }
};
