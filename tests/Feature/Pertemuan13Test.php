<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use App\Models\Contact;
use App\Models\Education;
use App\Models\Experience;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\RateLimiter;
use RuntimeException;
use Tests\TestCase;

class Pertemuan13Test extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $regularUser;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::forget('portfolio.experiences');
        Cache::forget('portfolio.educations');
        RateLimiter::clear('contact|127.0.0.1');

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->regularUser = User::factory()->create(['role' => 'user']);
    }

    public function test_experiences_page_caches_query_on_second_load(): void
    {
        Experience::create([
            'role' => 'Backend Developer',
            'organization' => 'Lab TRPL UGM',
            'period' => '2025 - 2026',
            'description' => 'Mengembangkan layanan web berbasis Laravel.',
            'sort_order' => 1,
        ]);

        $this->assertFalse(Cache::has('portfolio.experiences'));

        DB::flushQueryLog();
        DB::enableQueryLog();
        $first = $this->get(route('about'));
        $firstQueries = collect(DB::getQueryLog())
            ->filter(fn ($q) => str_contains($q['query'], 'experiences'))
            ->count();

        $first->assertOk()->assertSee('Backend Developer');
        $this->assertSame(1, $firstQueries);
        $this->assertTrue(Cache::has('portfolio.experiences'));

        DB::flushQueryLog();
        $second = $this->get(route('about'));
        $secondQueries = collect(DB::getQueryLog())
            ->filter(fn ($q) => str_contains($q['query'], 'experiences'))
            ->count();

        $second->assertOk()->assertSee('Backend Developer');
        $this->assertSame(0, $secondQueries);
    }

    public function test_educations_page_caches_query_on_second_load(): void
    {
        Education::create([
            'institution' => 'Universitas Gadjah Mada',
            'program' => 'D4 Teknologi Rekayasa Perangkat Lunak',
            'period' => '2024 - Sekarang',
            'description' => 'Studi rekayasa perangkat lunak berbasis proyek.',
            'sort_order' => 1,
        ]);

        $this->assertFalse(Cache::has('portfolio.educations'));

        DB::flushQueryLog();
        DB::enableQueryLog();
        $first = $this->get(route('education'));
        $firstQueries = collect(DB::getQueryLog())
            ->filter(fn ($q) => str_contains($q['query'], 'educations'))
            ->count();

        $first->assertOk()->assertSee('Universitas Gadjah Mada');
        $this->assertSame(1, $firstQueries);
        $this->assertTrue(Cache::has('portfolio.educations'));

        DB::flushQueryLog();
        $second = $this->get(route('education'));
        $secondQueries = collect(DB::getQueryLog())
            ->filter(fn ($q) => str_contains($q['query'], 'educations'))
            ->count();

        $second->assertOk()->assertSee('Universitas Gadjah Mada');
        $this->assertSame(0, $secondQueries);
    }

    public function test_cache_invalidation_for_experiences_and_educations(): void
    {
        $experience = Experience::create([
            'role' => 'Asisten Praktikum',
            'organization' => 'UGM',
            'period' => '2025',
            'description' => 'Membantu praktikum pemrograman web dasar.',
            'sort_order' => 1,
        ]);

        $education = Education::create([
            'institution' => 'SMA Negeri 1 Pekalongan',
            'program' => 'IPA',
            'period' => '2021 - 2024',
            'description' => 'Menempuh pendidikan menengah atas bidang sains.',
            'sort_order' => 1,
        ]);

        $this->get(route('about'))->assertOk();
        $this->get(route('education'))->assertOk();
        $this->assertTrue(Cache::has('portfolio.experiences'));
        $this->assertTrue(Cache::has('portfolio.educations'));

        $this->actingAs($this->admin)->put(route('post.experiences.update', $experience), [
            'role' => 'Lead Developer',
            'organization' => 'UGM',
            'period' => '2025 - 2026',
            'description' => 'Memimpin pengembangan modul backend Laravel.',
        ])->assertRedirect(route('post.experiences.index'));

        $this->assertFalse(Cache::has('portfolio.experiences'));
        $this->assertTrue(Cache::has('portfolio.educations'));

        $this->get(route('about'))->assertOk()->assertSee('Lead Developer');
        $this->assertTrue(Cache::has('portfolio.experiences'));

        $this->actingAs($this->admin)->delete(route('post.educations.destroy', $education))
            ->assertRedirect(route('post.educations.index'));

        $this->assertFalse(Cache::has('portfolio.educations'));
        $this->assertTrue(Cache::has('portfolio.experiences'));
    }

    public function test_admin_cache_widget_status_and_clear_action(): void
    {
        $this->post(route('post.cache.clear'))->assertRedirect('/login');
        $this->actingAs($this->regularUser)->post(route('post.cache.clear'))->assertForbidden();

        $this->get(route('about'))->assertOk();
        $this->get(route('education'))->assertOk();

        $before = $this->actingAs($this->admin)->get(route('post.dashboard'));
        $before->assertOk()
            ->assertViewHas('cacheExperiences', true)
            ->assertViewHas('cacheEducations', true)
            ->assertSee('Monitoring Cache')
            ->assertSee('Tersedia');

        $this->actingAs($this->admin)->post(route('post.cache.clear'), ['key' => 'experiences'])
            ->assertRedirect(route('post.dashboard'))
            ->assertSessionHas('success');

        $this->assertFalse(Cache::has('portfolio.experiences'));
        $this->assertTrue(Cache::has('portfolio.educations'));

        $this->actingAs($this->admin)->post(route('post.cache.clear'), ['key' => 'all'])
            ->assertRedirect(route('post.dashboard'));

        $this->assertFalse(Cache::has('portfolio.experiences'));
        $this->assertFalse(Cache::has('portfolio.educations'));

        $after = $this->actingAs($this->admin)->get(route('post.dashboard'));
        $after->assertOk()
            ->assertViewHas('cacheExperiences', false)
            ->assertViewHas('cacheEducations', false)
            ->assertSee('Kosong');
    }

    public function test_contact_submission_dispatches_job_to_database_queue(): void
    {
        Queue::fake();

        $response = $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.80'])
            ->post(route('contact.store'), [
                'name' => 'Rina Putri',
                'email' => 'rina@example.com',
                'subject' => 'Uji Queue',
                'message' => 'Pesan pengujian untuk memastikan job masuk antrean.',
            ]);

        $response->assertRedirect()->assertSessionHas('success');

        Queue::assertPushed(SendContactNotification::class, function ($job) {
            return $job->contact->email === 'rina@example.com';
        });
    }

    public function test_job_handle_and_failed_write_expected_logs_with_contact_id(): void
    {
        $contact = Contact::create([
            'name' => 'Dian Pratama',
            'email' => 'dian@example.com',
            'subject' => 'Uji Log Job',
            'message' => 'Pesan untuk pengujian method handle dan failed.',
            'is_read' => false,
        ]);

        Log::spy();

        $job = new SendContactNotification($contact);
        $job->handle();

        Log::shouldHaveReceived('info')
            ->once()
            ->withArgs(function ($message, $context) use ($contact) {
                return str_contains($message, 'Dian Pratama')
                    && ($context['contact_id'] ?? null) === $contact->id;
            });

        $job->failed(new RuntimeException('Simulasi gagal'));

        Log::shouldHaveReceived('error')
            ->once()
            ->withArgs(function ($message, $context) use ($contact) {
                return ($context['contact_id'] ?? null) === $contact->id
                    && ($context['error'] ?? null) === 'Simulasi gagal';
            });
    }

    public function test_dashboard_queue_widget_reflects_actual_pending_and_failed_counts(): void
    {
        config(['queue.default' => 'database']);

        $contact = Contact::create([
            'name' => 'Antrean Uji',
            'email' => 'antrean@example.com',
            'subject' => 'Pending Test',
            'message' => 'Pesan untuk pengujian jumlah pending jobs di database.',
            'is_read' => false,
        ]);

        SendContactNotification::dispatch($contact);

        DB::table('failed_jobs')->insert([
            'uuid' => '00000000-0000-0000-0000-000000000001',
            'connection' => 'database',
            'queue' => 'default',
            'payload' => '{}',
            'exception' => 'RuntimeException: Simulasi gagal',
            'failed_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)->get(route('post.dashboard'));

        $response->assertOk()
            ->assertSee('Monitoring Queue')
            ->assertSee('Pending Jobs')
            ->assertSee('Failed Jobs')
            ->assertViewHas('pendingJobs', 1)
            ->assertViewHas('failedJobs', 1);
    }

    public function test_database_cache_driver_handles_cache_hit_with_serializable_classes_disabled(): void
    {
        config([
            'cache.default' => 'database',
            'cache.serializable_classes' => false,
        ]);
        Cache::forgetDriver('database');

        Experience::create([
            'role' => 'Laravel Engineer',
            'organization' => 'UGM SV',
            'period' => '2025 - 2026',
            'description' => 'Mengelola caching database pada Laravel 13.',
            'sort_order' => 1,
        ]);

        Education::create([
            'institution' => 'Universitas Gadjah Mada',
            'program' => 'D4 TRPL',
            'period' => '2024 - Sekarang',
            'description' => 'Pendidikan vokasi rekayasa perangkat lunak.',
            'sort_order' => 1,
        ]);

        // 1st load (MISS) writes plain arrays to the database cache table
        $this->get(route('about'))->assertOk()->assertSee('Laravel Engineer');
        $this->get(route('education'))->assertOk()->assertSee('Universitas Gadjah Mada');

        $this->assertTrue(Cache::store('database')->has('portfolio.experiences'));
        $this->assertTrue(Cache::store('database')->has('portfolio.educations'));

        // 2nd load (HIT) unserializes safely without HTTP 500 and with 0 table queries
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get(route('about'))->assertOk()->assertSee('Laravel Engineer');
        $this->get(route('education'))->assertOk()->assertSee('Universitas Gadjah Mada');

        $tableQueries = collect(DB::getQueryLog())
            ->filter(fn ($q) => str_contains($q['query'], '"experiences"') || str_contains($q['query'], '"educations"'))
            ->count();

        $this->assertSame(0, $tableQueries);
    }
}
