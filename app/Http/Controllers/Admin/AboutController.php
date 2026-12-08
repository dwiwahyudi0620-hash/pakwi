<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\TimelineItem;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        return view('admin.about.index', [
            'timeline' => TimelineItem::orderBy('sort_order')->get(),
            'skills' => Skill::orderBy('sort_order')->get(),
            'certifications' => Certification::orderBy('sort_order')->get(),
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
}
