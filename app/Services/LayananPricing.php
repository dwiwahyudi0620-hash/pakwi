<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Str;

/**
 * Harga paket & tambahan Jasa Dibuatkan.
 *
 * Nilai awal berasal dari config/layanan.php. Bila admin mengubah harga
 * lewat dashboard (/admin/jasa-portofolio), nilai tersimpan di tabel
 * settings dan menimpa config, sehingga halaman jasa langsung berubah.
 */
class LayananPricing
{
    public static function packageKey(string $slug): string
    {
        return 'jasa_package_price_'.$slug;
    }

    public static function addonKey(string $slug): string
    {
        return 'jasa_addon_price_'.$slug;
    }

    /** Paket dengan harga efektif (settings menimpa config). */
    public static function packages(): array
    {
        return collect(config('layanan.packages', []))
            ->map(function (array $package) {
                $package['slug'] = $package['slug'] ?? Str::slug($package['name']);
                $override = Setting::get(self::packageKey($package['slug']));
                if ($override !== null && $override !== '') {
                    $package['price'] = (int) $override;
                }

                return $package;
            })
            ->all();
    }

    /** Tambahan opsional dengan harga efektif (settings menimpa config). */
    public static function addons(): array
    {
        return collect(config('layanan.addons', []))
            ->map(function (array $addon) {
                $addon['slug'] = $addon['slug'] ?? Str::slug($addon['name']);
                $override = Setting::get(self::addonKey($addon['slug']));
                if ($override !== null && $override !== '') {
                    $addon['price'] = (int) $override;
                }

                return $addon;
            })
            ->all();
    }

    public static function packageBySlug(?string $slug): ?array
    {
        foreach (self::packages() as $package) {
            if ($package['slug'] === $slug) {
                return $package;
            }
        }

        return null;
    }

    public static function addonBySlug(?string $slug): ?array
    {
        foreach (self::addons() as $addon) {
            if ($addon['slug'] === $slug) {
                return $addon;
            }
        }

        return null;
    }

    public static function setPackagePrice(string $slug, int $price): void
    {
        Setting::set(self::packageKey($slug), (string) $price, 'jasa');
    }

    public static function setAddonPrice(string $slug, int $price): void
    {
        Setting::set(self::addonKey($slug), (string) $price, 'jasa');
    }
}
