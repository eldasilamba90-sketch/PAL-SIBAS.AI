<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_rumahs', function (Blueprint $table) {
            if (!Schema::hasColumn('data_rumahs', 'foto_kk')) {
                $table->string('foto_kk')->nullable()->after('foto_ktp');
            }
            if (!Schema::hasColumn('data_rumahs', 'dokumen_tanah')) {
                $table->string('dokumen_tanah')->nullable()->after('foto_kk');
            }
            if (!Schema::hasColumn('data_rumahs', 'foto_depan')) {
                $table->string('foto_depan')->nullable()->after('dokumen_tanah');
            }
            if (!Schema::hasColumn('data_rumahs', 'foto_samping_kiri')) {
                $table->string('foto_samping_kiri')->nullable()->after('foto_depan');
            }
            if (!Schema::hasColumn('data_rumahs', 'foto_samping_kanan')) {
                $table->string('foto_samping_kanan')->nullable()->after('foto_samping_kiri');
            }
            if (!Schema::hasColumn('data_rumahs', 'foto_belakang')) {
                $table->string('foto_belakang')->nullable()->after('foto_samping_kanan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('data_rumahs', function (Blueprint $table) {
            foreach (['foto_kk', 'dokumen_tanah', 'foto_depan', 'foto_samping_kiri', 'foto_samping_kanan', 'foto_belakang'] as $col) {
                if (Schema::hasColumn('data_rumahs', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
