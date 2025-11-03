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
        Schema::table('transfer_note_datas', function (Blueprint $table) {
            $table->integer('from_department')->nullable()->after('id');
            $table->integer('to_department')->nullable()->after('from_department');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('transfer_note_datas', function (Blueprint $table) {
            $table->dropColumn(['from_department', 'to_department']);
        });
    }
};
