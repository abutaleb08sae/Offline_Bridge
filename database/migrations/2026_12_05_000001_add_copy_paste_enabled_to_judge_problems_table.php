<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('judge_problems', function (Blueprint $table) {
            $table->boolean('copy_paste_enabled')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('judge_problems', function (Blueprint $table) {
            $table->dropColumn('copy_paste_enabled');
        });
    }
};
