<?php

namespace App\Http\Controllers;

use App\Models\JasaOrder;
use App\Services\LayananPricing;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JasaPortofolioController extends Controller
{
    /** Simpan pesanan/konsultasi dari formulir halaman jasa. */
    public function store(Request $request)
    {
        $packageSlugs = collect(LayananPricing::packages())->pluck('slug')->all();
        $addonSlugs = collect(LayananPricing::addons())->pluck('slug')->all();

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'contact' => 'required|string|max:100',
            'package' => ['required', 'string', Rule::in([...$packageSlugs, 'konsultasi'])],
            'addons' => 'nullable|array|max:10',
            'addons.*' => ['string', Rule::in($addonSlugs)],
            'message' => 'nullable|string|max:2000',
            'website' => 'nullable|max:0', // honeypot anti-spam
        ]);

        $package = LayananPricing::packageBySlug($data['package']);
        $addons = collect($data['addons'] ?? [])
            ->unique()
            ->map(fn ($slug) => LayananPricing::addonBySlug($slug))
            ->filter()
            ->map(fn (array $addon) => [
                'slug' => $addon['slug'],
                'name' => $addon['name'],
                'price' => (int) $addon['price'],
            ])
            ->values();

        // Nilai pesanan dikunci dari harga yang berlaku saat pesanan masuk.
        $total = (int) ($package['price'] ?? 0) + (int) $addons->sum('price');

        JasaOrder::create([
            'name' => $data['name'],
            'contact' => $data['contact'],
            'package_slug' => $package['slug'] ?? null,
            'package_name' => $package['name'] ?? 'Konsultasi dulu (belum memilih paket)',
            'addons' => $addons->all() ?: null,
            'message' => $data['message'] ?? null,
            'status' => 'baru',
            'total_price' => $total,
        ]);

        return redirect()
            ->to(route('layanan.portofolio').'#pesan')
            ->with('jasa_success', 'Pesanan terkirim. Terima kasih — pesanan Anda tersimpan dan akan dihubungi melalui kontak yang Anda cantumkan.');
    }
}
