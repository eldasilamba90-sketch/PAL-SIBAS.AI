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
        Schema::table('data_rumahs', function (Blueprint $table) {
            $table->string('rt', 10)->default('01')->after('lingkungan');
            $table->string('rw', 10)->default('01')->after('rt');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('data_rumahs', function (Blueprint $table) {
            $table->dropColumn(['rt', 'rw']);
        });
    }
};
