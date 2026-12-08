<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Project;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'counts' => [
                'posts' => Post::count(),
                'published' => Post::where('status', 'published')->count(),
                'drafts' => Post::where('status', 'draft')->count(),
                'projects' => Project::count(),
                'apps' => Project::where('kind', 'app')->count(),
                'messages' => ContactMessage::count(),
                'unreadMessages' => ContactMessage::where('is_read', false)->count(),
            ],
            'latestPosts' => Post::latest()->take(5)->get(),
            'latestMessages' => ContactMessage::latest()->take(5)->get(),
            'draftPosts' => Post::where('status', 'draft')->latest()->take(5)->get(),
        ]);
    }
}
