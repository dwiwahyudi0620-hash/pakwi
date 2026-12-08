<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\TimelineItem;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        return view('public.home', [
            'featuredApps' => Project::public()->apps()->featured()->orderBy('sort_order')->take(6)->get(),
            'latestPosts' => Post::published()->take(3)->get(),
            'stats' => [
                ['value' => Setting::get('stat_teaching_years', '18'), 'label' => Setting::get('stat_teaching_label', 'Tahun Mengajar')],
                ['value' => Setting::get('stat_apps', '12'), 'label' => Setting::get('stat_apps_label', 'Aplikasi Dibangun')],
                ['value' => Setting::get('stat_students', '1.273'), 'label' => Setting::get('stat_students_label', 'Siswa Gladi ASAS 2026')],
                ['value' => Setting::get('stat_roles', '3'), 'label' => Setting::get('stat_roles_label', 'Komunitas Dipimpin')],
            ],
        ]);
    }

    public function about()
    {
        return view('public.about', [
            'timeline' => TimelineItem::orderBy('sort_order')->get(),
            'skills' => Skill::orderBy('sort_order')->get(),
            'certifications' => Certification::orderBy('sort_order')->get(),
            'roles' => array_filter(explode('|', (string) Setting::get('about_roles', ''))),
        ]);
    }

    public function portfolio(Request $request)
    {
        $categories = Project::public()->portfolio()
            ->select('category')->distinct()->orderBy('category')->pluck('category')->filter();
        $query = Project::public()->portfolio()->orderBy('sort_order');
        if ($request->filled('kategori')) {
            $query->where('category', $request->kategori);
        }
        return view('public.portfolio', [
            'projects' => $query->get(),
            'categories' => $categories,
            'activeCategory' => $request->kategori,
        ]);
    }

    public function portfolioShow(string $slug)
    {
        $project = Project::public()->portfolio()->where('slug', $slug)->firstOrFail();
        $related = Project::public()->portfolio()
            ->where('id', '!=', $project->id)
            ->where('category', $project->category)
            ->orderBy('sort_order')->take(3)->get();
        return view('public.portfolio-show', compact('project', 'related'));
    }

    public function apps(Request $request)
    {
        $categories = Project::public()->apps()
            ->select('category')->distinct()->orderBy('category')->pluck('category')->filter();
        $query = Project::public()->apps()->orderBy('sort_order');
        if ($request->filled('kategori')) {
            $query->where('category', $request->kategori);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            });
        }
        return view('public.apps', [
            'apps' => $query->get(),
            'categories' => $categories,
            'activeCategory' => $request->kategori,
            'q' => $request->q,
        ]);
    }

    public function news()
    {
        return view('public.news', [
            'posts' => Post::published()->paginate(9),
        ]);
    }

    public function newsShow(string $slug)
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();
        $related = Post::published()->where('id', '!=', $post->id)
            ->orderByDesc('published_at')->take(3)->get();
        return view('public.news-show', compact('post', 'related'));
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'contact' => 'required|string|max:100',
            'subject' => 'nullable|string|max:150',
            'message' => 'required|string|max:2000',
            'website' => 'nullable|max:0', // honeypot anti-spam
        ]);

        unset($data['website']);
        ContactMessage::create($data);

        return back()->with('success', 'Pesan terkirim. Terima kasih — pesan Anda tersimpan dan akan dibaca pemilik.');
    }

    public function sitemap()
    {
        $posts = Post::published()->get();
        $projects = Project::public()->get();
        return response()
            ->view('public.sitemap', compact('posts', 'projects'))
            ->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        return response("User-agent: *\nAllow: /\nSitemap: " . url('/sitemap.xml') . "\n")
            ->header('Content-Type', 'text/plain');
    }
}
