<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('educations', function (Blueprint $table) {
            $table->id();
            $table->string('institution', 150);
            $table->string('program', 150);
            $table->string('period', 60);
            $table->text('description');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        if (app()->runningUnitTests()) {
            return;
        }

        $now = now();
        DB::table('educations')->insert([
            [
                'institution' => 'Universitas Gadjah Mada',
                'program' => 'D4 Teknologi Rekayasa Perangkat Lunak',
                'period' => '2024 — Sekarang',
                'description' => 'Saat ini sedang menempuh perkuliahan di program studi D4 Teknologi Rekayasa Perangkat Lunak. Fokus pembelajaran meliputi dasar-dasar pemrograman, struktur data, basis data, dan pengembangan aplikasi web.',
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'institution' => 'SMA Negeri 1 Pekalongan',
                'program' => 'Kurikulum Merdeka',
                'period' => '2021 — 2024',
                'description' => 'Menyelesaikan pendidikan menengah atas dengan Kurikulum Merdeka, dengan fokus peminatan yang mengarah ke bidang sains/IPA.',
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('educations');
    }
};
