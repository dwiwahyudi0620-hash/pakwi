<?php

namespace Tests\Feature;

use App\Models\JasaOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JasaPortofolioTest extends TestCase
{
    use RefreshDatabase;

    protected function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_halaman_jasa_menampilkan_label_dan_harga_awal(): void
    {
        $this->get(route('layanan.portofolio'))
            ->assertOk()
            ->assertSee('Jasa Dibuatkan')
            ->assertSee('Ingin buat sendiri? Lihat Platform Buat Sendiri (gratis)')
            ->assertSee('https://pakwi.my.id/buat-portofolio/', false)
            ->assertSee('Rp499.000')
            ->assertSee('Rp999.000')
            ->assertSee('Rp1.499.000')
            ->assertSee('Formulir Pemesanan / Konsultasi');
    }

    public function test_pesanan_tersimpan_dengan_nilai_paket_dan_tambahan(): void
    {
        $res = $this->post(route('layanan.pesan'), [
            'name' => 'Bu Sari Uji',
            'contact' => 'sari-uji@example.com',
            'package' => 'profesional',
            'addons' => ['domain-com', 'dwibahasa'],
            'message' => 'Butuh portofolio guru.',
        ]);

        $res->assertRedirect(route('layanan.portofolio').'#pesan');
        $res->assertSessionHas('jasa_success');

        $order = JasaOrder::first();
        $this->assertNotNull($order);
        $this->assertSame('Profesional', $order->package_name);
        $this->assertSame('baru', $order->status);
        // 999.000 + 250.000 + 500.000
        $this->assertSame(1749000, $order->total_price);
        $this->assertCount(2, $order->addons);
    }

    public function test_konsultasi_tanpa_paket_dan_honeypot(): void
    {
        $this->post(route('layanan.pesan'), [
            'name' => 'Pak Budi Uji',
            'contact' => '081200000000',
            'package' => 'konsultasi',
        ])->assertSessionHas('jasa_success');
        $this->assertSame(0, JasaOrder::first()->total_price);

        // Honeypot terisi -> ditolak validasi, tidak tersimpan.
        $this->post(route('layanan.pesan'), [
            'name' => 'Bot',
            'contact' => 'bot@example.com',
            'package' => 'dasar',
            'website' => 'https://spam.example',
        ])->assertSessionHasErrors('website');
        $this->assertSame(1, JasaOrder::count());
    }

    public function test_dashboard_hanya_admin(): void
    {
        $this->get(route('admin.jasa.index'))->assertRedirect(route('login'));

        $user = User::factory()->create(['is_admin' => false]);
        $this->actingAs($user)->get(route('admin.jasa.index'))->assertForbidden();
    }

    public function test_admin_mengelola_pesanan_status_catatan_arsip_hapus(): void
    {
        $order = JasaOrder::create([
            'name' => 'Bu Ani Uji', 'contact' => 'ani@example.com',
            'package_slug' => 'dasar', 'package_name' => 'Dasar',
            'status' => 'baru', 'total_price' => 499000,
        ]);

        $admin = $this->admin();
        $this->actingAs($admin)->get(route('admin.jasa.index'))
            ->assertOk()
            ->assertSee('Bu Ani Uji')
            ->assertSee('Rp499.000')
            ->assertSee('Nilai Pesanan Aktif');

        $this->actingAs($admin)->patch(route('admin.jasa.update', $order), [
            'status' => 'dp50', 'admin_note' => 'DP diterima.',
        ])->assertSessionHas('success');
        $this->assertSame('dp50', $order->fresh()->status);
        $this->assertSame('DP diterima.', $order->fresh()->admin_note);

        // Filter status
        // Kontak hanya tampil di tabel (nama juga muncul di pesan flash sukses).
        $this->actingAs($admin)->get(route('admin.jasa.index', ['status' => 'baru']))
            ->assertDontSee('ani@example.com');
        $this->actingAs($admin)->get(route('admin.jasa.index', ['status' => 'dp50']))
            ->assertSee('Bu Ani Uji');

        $this->actingAs($admin)->post(route('admin.jasa.archive', $order));
        $this->assertNotNull($order->fresh()->archived_at);
        $this->actingAs($admin)->get(route('admin.jasa.index'))->assertDontSee('ani@example.com');
        $this->actingAs($admin)->get(route('admin.jasa.index', ['status' => 'arsip']))
            ->assertSee('Bu Ani Uji');

        $this->actingAs($admin)->delete(route('admin.jasa.destroy', $order));
        $this->assertSame(0, JasaOrder::count());
    }

    public function test_admin_ubah_harga_langsung_tampil_di_halaman_jasa(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.jasa.prices'), [
            'package_prices' => ['dasar' => 599000, 'profesional' => 999000, 'premium-dosen' => 1499000],
            'addon_prices' => ['domain-com' => 275000, 'dwibahasa' => 500000, 'halaman-tambahan' => 300000],
        ])->assertSessionHas('success');

        $this->get(route('layanan.portofolio'))
            ->assertOk()
            ->assertSee('Rp599.000')
            ->assertSee('Rp275.000')
            ->assertDontSee('Rp499.000');

        // Pesanan baru memakai harga terbaru.
        $this->post(route('layanan.pesan'), [
            'name' => 'Bu Rina Uji', 'contact' => 'rina@example.com',
            'package' => 'dasar', 'addons' => ['domain-com'],
        ]);
        $this->assertSame(599000 + 275000, JasaOrder::first()->total_price);
    }
}
