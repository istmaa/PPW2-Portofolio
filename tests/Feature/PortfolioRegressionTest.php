<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\User;
use Database\Seeders\ProjectSampleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_hide_admin_action_buttons_from_guests_and_show_contact_link(): void
    {
        $project = Project::create([
            'title' => 'Proyek Publik Terverifikasi',
            'description' => 'Deskripsi proyek publik untuk pengujian tombol admin.',
            'status' => 'published',
            'technology' => 'Laravel',
        ]);

        $indexResponse = $this->get(route('projects.index'));
        $indexResponse->assertOk()
            ->assertSee(route('contact'))
            ->assertDontSee('Tambah Project')
            ->assertDontSee(route('projects.trash'));

        $showResponse = $this->get(route('projects.show', $project));
        $showResponse->assertOk()
            ->assertSee('Proyek Publik Terverifikasi')
            ->assertDontSee('Edit Project')
            ->assertDontSee('Hapus Project');
    }

    public function test_draft_project_detail_returns_404_for_non_admins_and_200_for_admin(): void
    {
        $draft = Project::create([
            'title' => 'Proyek Draft Rahasia',
            'description' => 'Masih dalam tahap penyusunan internal.',
            'status' => 'draft',
        ]);

        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->get(route('projects.show', $draft))->assertNotFound();
        $this->actingAs($user)->get(route('projects.show', $draft))->assertNotFound();
        $this->actingAs($admin)->get(route('projects.show', $draft))
            ->assertOk()
            ->assertSee('Proyek Draft Rahasia');
    }

    public function test_admin_can_create_and_update_project_with_category(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $web = Category::create(['name' => 'Web Development', 'slug' => 'web-development']);
        $backend = Category::create(['name' => 'Backend & Services', 'slug' => 'backend-services']);

        $this->actingAs($admin)->post(route('projects.store'), [
            'title' => 'Layanan Inventaris Kampus',
            'description' => 'Aplikasi pengelolaan data perangkat praktikum laboratorium.',
            'status' => 'published',
            'category_id' => $web->id,
            'technology' => 'Laravel',
        ])->assertRedirect(route('projects.index'));

        $project = Project::where('title', 'Layanan Inventaris Kampus')->firstOrFail();
        $this->assertSame($web->id, $project->category_id);

        $this->actingAs($admin)->put(route('projects.update', $project), [
            'title' => 'Layanan Inventaris Kampus',
            'description' => 'Aplikasi pengelolaan data perangkat praktikum laboratorium.',
            'status' => 'published',
            'category_id' => $backend->id,
            'technology' => 'Laravel',
        ])->assertRedirect(route('projects.show', $project));

        $project->refresh();
        $this->assertSame($backend->id, $project->category_id);
    }

    public function test_project_sample_seeder_is_idempotent_across_repeated_runs(): void
    {
        $this->seed(ProjectSampleSeeder::class);
        $this->seed(ProjectSampleSeeder::class);

        $this->assertSame(25, Project::count());
        $this->assertSame(25, Project::distinct('title')->count('title'));
        $this->assertSame(25, Project::whereNotNull('category_id')->count());
    }

    public function test_homepage_displays_real_published_projects_and_excludes_drafts(): void
    {
        Project::create([
            'title' => 'Aplikasi Katalog Publik',
            'description' => 'Proyek yang siap tampil di halaman beranda.',
            'status' => 'published',
            'technology' => 'Laravel',
            'project_date' => '2026-05-01',
        ]);

        Project::create([
            'title' => 'Catatan Draft Internal',
            'description' => 'Tidak boleh muncul di halaman beranda.',
            'status' => 'draft',
            'technology' => 'PHP',
            'project_date' => '2026-05-02',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Aplikasi Katalog Publik')
            ->assertDontSee('Catatan Draft Internal');
    }

    public function test_admin_experiences_and_educations_views_render_inline_edit_forms(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $experience = Experience::create([
            'role' => 'Asisten Lab',
            'organization' => 'UGM',
            'period' => '2025 - 2026',
            'description' => 'Mendampingi praktikum pemrograman web.',
            'sort_order' => 1,
        ]);

        $education = Education::create([
            'institution' => 'Universitas Gadjah Mada',
            'program' => 'D4 TRPL',
            'period' => '2024 - Sekarang',
            'description' => 'Program studi rekayasa perangkat lunak.',
            'sort_order' => 1,
        ]);

        $this->actingAs($admin)->get(route('post.experiences.index'))
            ->assertOk()
            ->assertSee(route('post.experiences.update', $experience), false);

        $this->actingAs($admin)->get(route('post.educations.index'))
            ->assertOk()
            ->assertSee(route('post.educations.update', $education), false);
    }

    public function test_projects_catalog_filters_by_type_and_category_and_labels_planned_work(): void
    {
        $web = Category::create(['name' => 'Web Development', 'slug' => 'web-development']);
        $mobile = Category::create(['name' => 'Mobile App', 'slug' => 'mobile-app']);

        Project::create([
            'title' => 'SteamRent',
            'description' => 'Game rental web application built with PHP and MySQL.',
            'status' => 'published',
            'project_type' => 'actual',
            'is_featured' => true,
            'technology' => 'PHP',
            'category_id' => $web->id,
            'repository_url' => 'https://github.com/istmaa/steamrent-game-rental',
        ]);

        Project::create([
            'title' => 'TP Laboratory Android App',
            'description' => 'Currently in the planning stage; implementation has not started.',
            'status' => 'published',
            'project_type' => 'planned',
            'is_featured' => true,
            'technology' => 'Kotlin',
            'category_id' => $mobile->id,
        ]);

        Project::create([
            'title' => 'Demo Sample Inventory',
            'description' => 'Practice demo project for pagination testing.',
            'status' => 'published',
            'project_type' => 'sample',
            'technology' => 'Laravel',
            'category_id' => $web->id,
        ]);

        $this->get(route('projects.index', ['type' => 'actual']))
            ->assertOk()
            ->assertSee('SteamRent')
            ->assertSee('TP Laboratory Android App')
            ->assertSee('In Planning')
            ->assertDontSee('Demo Sample Inventory');

        $this->get(route('projects.index', ['type' => 'sample']))
            ->assertOk()
            ->assertSee('Demo Sample Inventory')
            ->assertDontSee('SteamRent');

        $this->get(route('projects.index', ['category' => 'mobile-app']))
            ->assertOk()
            ->assertSee('TP Laboratory Android App')
            ->assertDontSee('SteamRent');
    }

    public function test_admin_can_save_project_type_featured_and_external_urls(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('projects.store'), [
            'title' => 'HQ Backend Service',
            'description' => 'REST API service built with Laravel for academic coursework.',
            'status' => 'published',
            'project_type' => 'actual',
            'is_featured' => '1',
            'technology' => 'Laravel',
            'repository_url' => 'https://github.com/istmaa/PPW2-Portofolio',
            'live_url' => 'https://haqi-steamrent.trpl25.com',
        ])->assertRedirect(route('projects.index'));

        $this->assertDatabaseHas('projects', [
            'title' => 'HQ Backend Service',
            'project_type' => 'actual',
            'is_featured' => true,
            'repository_url' => 'https://github.com/istmaa/PPW2-Portofolio',
            'live_url' => 'https://haqi-steamrent.trpl25.com',
        ]);
    }

    public function test_project_cover_url_and_responsive_concept_disclosure_work_for_bundled_and_uploaded_assets(): void
    {
        $realScreenshot = Project::create([
            'title' => 'SteamRent',
            'description' => 'Aplikasi web penyewaan game digital menggunakan PHP Native dan MySQL.',
            'status' => 'published',
            'project_type' => 'actual',
            'thumbnail' => 'images/projects/selected/steam-rent.jpg',
        ]);

        $plannedMobileConcept = Project::create([
            'title' => 'TP Laboratory Research Group Android App',
            'description' => 'Rencana aplikasi Android adaptasi website TP Laboratory.',
            'status' => 'published',
            'project_type' => 'planned',
            'thumbnail' => 'images/projects/selected/tp-laboratory-research-group-android-app.jpg',
        ]);

        $demoPhoto = Project::create([
            'title' => 'E-Commerce UMKM Batik Tradisional',
            'description' => 'Aplikasi katalog dan pemesanan produk batik UMKM.',
            'status' => 'published',
            'project_type' => 'sample',
            'thumbnail' => 'images/projects/demo/e-commerce-umkm-batik-tradisional.jpg',
        ]);

        $uploaded = Project::create([
            'title' => 'Unggahan Asli',
            'description' => 'Proyek dengan thumbnail yang diunggah melalui panel admin.',
            'status' => 'published',
            'project_type' => 'sample',
            'thumbnail' => 'projects/thumbnails/example.png',
        ]);

        $this->assertSame(asset('images/projects/selected/steam-rent.jpg'), $realScreenshot->thumbnailUrl());
        $this->assertFalse($realScreenshot->isResponsiveConceptCover());
        $this->assertFalse($realScreenshot->isContextualPhotoCover());

        $this->assertSame(asset('images/projects/selected/tp-laboratory-research-group-android-app.jpg'), $plannedMobileConcept->thumbnailUrl());
        $this->assertTrue($plannedMobileConcept->isResponsiveConceptCover());

        $this->assertSame(asset('images/projects/demo/e-commerce-umkm-batik-tradisional.jpg'), $demoPhoto->thumbnailUrl());
        $this->assertTrue($demoPhoto->isContextualPhotoCover());

        $this->assertSame(asset('storage/projects/thumbnails/example.png'), $uploaded->thumbnailUrl());
        $this->assertFalse($uploaded->isResponsiveConceptCover());

        $this->get(route('projects.show', $realScreenshot))
            ->assertOk()
            ->assertSee('Tangkapan layar antarmuka asli proyek.');

        $this->get(route('projects.show', $plannedMobileConcept))
            ->assertOk()
            ->assertSee('versi responsif mobile');

        $this->get(route('projects.show', $demoPhoto))
            ->assertOk()
            ->assertSee('Foto kontekstual berlisensi terbuka');
    }

    public function test_homepage_uses_hq_brand_haqi_greeting_and_full_stack_direction(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Halo, aku Haqi.')
            ->assertSee('FULL STACK DEVELOPER')
            ->assertSee('Selected Projects')
            ->assertSee('Frontend Development')
            ->assertSee('Backend Development')
            ->assertSee('Database Management')
            ->assertSee('Tools &amp; Technologies', false)
            ->assertSee('Download CV')
            ->assertDontSee('HQ.');
    }

    public function test_admin_workspace_bar_omits_redundant_settings_link_while_keeping_profile_route(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('post.dashboard'))
            ->assertOk()
            ->assertDontSee('>Settings<', false)
            ->assertSee(route('profile.show'));
    }

    public function test_all_public_pages_share_the_same_dark_hq_footer(): void
    {
        $project = Project::create([
            'title' => 'Proyek Footer Check',
            'description' => 'Memastikan shared dark footer tampil konsisten pada seluruh halaman publik.',
            'status' => 'published',
            'project_type' => 'actual',
        ]);

        foreach ([
            route('home'),
            route('about'),
            route('education'),
            route('projects.index'),
            route('projects.show', $project),
            route('contact'),
        ] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('class="site-header surface-dark"', false)
                ->assertSee('class="site-footer surface-dark"', false)
                ->assertSee('Haydar Istma Ulhaq')
                ->assertSee('ulhaqhaydar@gmail.com')
                ->assertSee('github.com/istmaa');
        }
    }
}
