<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('role', 120);
            $table->string('organization', 150);
            $table->string('period', 60);
            $table->text('description');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        if (app()->runningUnitTests()) {
            return;
        }

        $now = now();
        DB::table('experiences')->insert([
            [
                'role' => 'Full-Stack Web Developer (Proyek Perkuliahan)',
                'organization' => 'D4 Teknologi Rekayasa Perangkat Lunak, UGM',
                'period' => '2025 — Sekarang',
                'description' => 'Mengembangkan aplikasi web berbasis Laravel dan MySQL mulai dari perancangan basis data, autentikasi, REST API, hingga pengujian otomatis.',
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'role' => 'Peserta Praktikum Pemrograman Web 2',
                'organization' => 'Sekolah Vokasi Universitas Gadjah Mada',
                'period' => '2025 — 2026',
                'description' => 'Membangun website portofolio dinamis secara bertahap dengan fitur CRUD, upload galeri, pencarian dan filter, rate limiting, caching, serta queue.',
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
