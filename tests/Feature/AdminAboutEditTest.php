<?php

namespace Tests\Feature;

use App\Models\Certification;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\TimelineItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminAboutEditTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_can_edit_timeline_skill_certification(): void
    {
        $item = TimelineItem::create(['year' => '2000', 'title' => 'Lama', 'description' => 'x', 'sort_order' => 1]);
        $skill = Skill::create(['name' => 'Lama', 'category' => 'A', 'sort_order' => 1]);
        $cert = Certification::create(['name' => 'Lama', 'issuer' => 'X', 'year' => '2020', 'sort_order' => 1]);

        $this->actingAs($this->admin)->put(route('admin.about.timeline.update', $item), [
            'year' => '2001', 'title' => 'Baru', 'description' => 'y',
        ])->assertRedirect();
        $this->assertDatabaseHas('timeline_items', ['id' => $item->id, 'year' => '2001', 'title' => 'Baru', 'description' => 'y', 'sort_order' => 1]);

        $this->actingAs($this->admin)->put(route('admin.about.skill.update', $skill), [
            'name' => 'Baru', 'category' => 'B',
        ])->assertRedirect();
        $this->assertDatabaseHas('skills', ['id' => $skill->id, 'name' => 'Baru', 'category' => 'B']);

        $this->actingAs($this->admin)->put(route('admin.about.certification.update', $cert), [
            'name' => 'Baru', 'issuer' => 'Y', 'year' => '2021',
        ])->assertRedirect();
        $this->assertDatabaseHas('certifications', ['id' => $cert->id, 'name' => 'Baru', 'issuer' => 'Y', 'year' => '2021']);
    }

    public function test_admin_can_upload_hero_photo_and_page_shows_browse(): void
    {
        Setting::set('profile_photo_url', '/images/foto-profil.jpg', 'site');
        $this->actingAs($this->admin)->get(route('admin.about.index'))
            ->assertOk()->assertSee('Pilih Foto (Browse)')->assertSee('Foto Profil / Hero Beranda');

        $this->actingAs($this->admin)->post(route('admin.about.photo'), [
            'photo' => UploadedFile::fake()->image('uji.jpg', 400, 500),
        ])->assertRedirect();

        $url = setting('profile_photo_url');
        $this->assertStringStartsWith('/images/uploads/foto-hero-', $url);
        $this->assertFileExists(public_path(ltrim($url, '/')));
        @unlink(public_path(ltrim($url, '/')));
    }

    public function test_admin_can_edit_hero_info_and_home_shows_it(): void
    {
        $this->actingAs($this->admin)->get(route('admin.about.index'))
            ->assertOk()->assertSee('Info Ringkas Bawah Foto')->assertSee('Wisudawan Terbaik');
        $this->actingAs($this->admin)->post(route('admin.about.hero-info'), [
            'items' => [
                ['label' => 'Bidang', 'value' => 'Uji Bidang', 'visible' => '1'],
                ['label' => 'Rahasia', 'value' => 'Sembunyi'],
                ['label' => 'Predikat S2', 'value' => 'Sorot Uji', 'highlight' => '1', 'visible' => '1'],
            ],
        ])->assertRedirect();
        $this->get('/')->assertOk()->assertSee('Uji Bidang')->assertSee('Sorot Uji')->assertDontSee('Sembunyi');
        $this->post(route('admin.about.hero-info'), ['items' => []])->assertRedirect(route('login'));
    }

    public function test_guest_cannot_edit_or_upload(): void
    {
        $item = TimelineItem::create(['year' => '2000', 'title' => 'Lama', 'sort_order' => 1]);
        $this->put(route('admin.about.timeline.update', $item), ['year' => '2001', 'title' => 'Baru'])
            ->assertRedirect(route('login'));
        $this->post(route('admin.about.photo'), ['photo' => UploadedFile::fake()->image('x.jpg')])
            ->assertRedirect(route('login'));
    }
}
