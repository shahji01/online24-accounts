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
        Schema::table('return_grn_datas', function (Blueprint $table) {
            $table->integer('grn_id')->default(0)->after('po_data_id');
            $table->integer('grn_data_id')->default(0)->after('grn_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('return_grn_datas', function (Blueprint $table) {
            //
        });
    }
};
