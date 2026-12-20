<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\TimelineItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AboutController extends Controller
{
    public function index()
    {
        return view('admin.about.index', [
            'timeline' => TimelineItem::orderBy('sort_order')->get(),
            'skills' => Skill::orderBy('sort_order')->get(),
            'certifications' => Certification::orderBy('sort_order')->get(),
            'heroInfo' => hero_info_items(),
        ]);
    }

    public function updateBio(Request $request)
    {
        $data = $request->validate([
            'about_bio' => 'required|string|max:5000',
            'about_roles' => 'nullable|string|max:1000',
            'profile_photo_url' => ['nullable', 'string', 'max:255', function ($attribute, $value, $fail) {
                if ($value !== '' && ! filter_var($value, FILTER_VALIDATE_URL) && ! str_starts_with($value, '/')) {
                    $fail('URL foto profil harus berupa URL lengkap (https://…) atau alamat di situs ini (/images/…).');
                }
            }],
        ]);
        Setting::set('about_bio', $data['about_bio'], 'about');
        Setting::set('about_roles', $data['about_roles'] ?? '', 'about');
        Setting::set('profile_photo_url', $data['profile_photo_url'] ?? '', 'site');
        return back()->with('success', 'Bio dan peran diperbarui.');
    }

    public function updateHeroInfo(Request $request)
    {
        $data = $request->validate([
            'items' => 'nullable|array|max:20',
            'items.*.label' => 'nullable|string|max:60',
            'items.*.value' => 'nullable|string|max:160',
            'items.*.highlight' => 'nullable|boolean',
            'items.*.visible' => 'nullable|boolean',
        ]);
        $items = [];
        foreach ($data['items'] ?? [] as $item) {
            $label = trim((string) ($item['label'] ?? ''));
            $value = trim((string) ($item['value'] ?? ''));
            if ($label === '' && $value === '') continue;
            $items[] = [
                'label' => $label,
                'value' => $value,
                'highlight' => ! empty($item['highlight']),
                'visible' => ! empty($item['visible']),
            ];
        }
        Setting::set('hero_info', json_encode($items, JSON_UNESCAPED_UNICODE), 'about');
        return back()->with('success', 'Info ringkas bawah foto diperbarui.');
    }

    public function storeTimeline(Request $request)
    {
        $data = $request->validate([
            'year' => 'required|string|max:20',
            'title' => 'required|string|max:200',
            'description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0',
        ]);
        TimelineItem::create($data);
        return back()->with('success', 'Linimasa ditambahkan.');
    }

    public function destroyTimeline(TimelineItem $item)
    {
        $item->delete();
        return back()->with('success', 'Linimasa dihapus.');
    }

    public function updateTimeline(Request $request, TimelineItem $item)
    {
        $data = $request->validate([
            'year' => 'required|string|max:20',
            'title' => 'required|string|max:200',
            'description' => 'nullable|string|max:500',
        ]);
        $item->update($data);
        return back()->with('success', 'Linimasa diperbarui.');
    }

    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'photo.required' => 'Pilih berkas foto terlebih dahulu.',
            'photo.image' => 'Berkas harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $file = $request->file('photo');
        $dir = public_path('images/uploads');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        // Cadangkan foto lama yang berupa berkas lokal sebelum diganti.
        $old = (string) setting('profile_photo_url');
        $oldPath = parse_url($old, PHP_URL_PATH) ?: '';
        if ($oldPath && str_starts_with($oldPath, '/images/') && is_file(public_path(ltrim($oldPath, '/')))) {
            $backupDir = storage_path('backups-foto-hero');
            if (! is_dir($backupDir)) {
                mkdir($backupDir, 0755, true);
            }
            @copy(public_path(ltrim($oldPath, '/')), $backupDir.'/'.date('Ymd-His').'-'.basename($oldPath));
        }
        $name = 'foto-hero-'.date('Ymd-His').'-'.Str::random(6).'.'.strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $file->move($dir, $name);
        Setting::set('profile_photo_url', '/images/uploads/'.$name, 'site');
        return back()->with('success', 'Foto hero beranda berhasil diganti.');
    }

    public function storeSkill(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'category' => 'nullable|string|max:80',
        ]);
        Skill::create(array_merge($data, ['sort_order' => Skill::max('sort_order') + 1]));
        return back()->with('success', 'Keahlian ditambahkan.');
    }

    public function destroySkill(Skill $skill)
    {
        $skill->delete();
        return back()->with('success', 'Keahlian dihapus.');
    }

    public function updateSkill(Request $request, Skill $skill)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'category' => 'nullable|string|max:80',
        ]);
        $skill->update($data);
        return back()->with('success', 'Keahlian diperbarui.');
    }

    public function storeCertification(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:200',
            'issuer' => 'nullable|string|max:150',
            'year' => 'nullable|string|max:20',
        ]);
        Certification::create(array_merge($data, ['sort_order' => Certification::max('sort_order') + 1]));
        return back()->with('success', 'Sertifikasi ditambahkan.');
    }

    public function destroyCertification(Certification $certification)
    {
        $certification->delete();
        return back()->with('success', 'Sertifikasi dihapus.');
    }

    public function updateCertification(Request $request, Certification $certification)
    {
        $data = $request->validate([
            'name' => 'required|string|max:200',
            'issuer' => 'nullable|string|max:150',
            'year' => 'nullable|string|max:20',
        ]);
        $certification->update($data);
        return back()->with('success', 'Sertifikasi diperbarui.');
    }
}
