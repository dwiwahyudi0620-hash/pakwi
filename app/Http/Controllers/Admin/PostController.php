<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostShare;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::latest();
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }
        return view('admin.posts.index', [
            'posts' => $query->paginate(15)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('admin.posts.form', ['post' => new Post(['status' => 'draft', 'author' => 'Dwi Wahyudi'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = Str::slug($data['title']);
        $post = Post::create($data);
        PostShare::ensureFor($post);
        return redirect()->route('admin.posts.edit', $post)->with('success', 'Berita disimpan sebagai draf. Lengkapi lalu terbitkan.');
    }

    public function edit(Post $post)
    {
        $post->load('shares');
        PostShare::ensureFor($post);
        $post->load('shares');
        return view('admin.posts.form', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $data = $this->validated($request);
        $data['slug'] = Str::slug($data['title']);
        if ($request->boolean('publish_after_save')) {
            $data['status'] = 'published';
        }
        if (($data['status'] ?? '') === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }
        $post->update($data);
        PostShare::ensureFor($post);
        $message = $data['status'] === 'published'
            ? 'Berita disimpan dan diterbitkan, kini tampil di /berita.'
            : 'Berita diperbarui.';
        return redirect()->route('admin.posts.index')->with('success', $message);
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Berita dihapus.');
    }

    public function publish(Post $post)
    {
        $post->update(['status' => 'published', 'published_at' => $post->published_at ?? now()]);
        return back()->with('success', 'Berita diterbitkan dan kini tampil di /berita.');
    }

    public function unpublish(Post $post)
    {
        $post->update(['status' => 'draft']);
        return back()->with('success', 'Berita dikembalikan ke draf.');
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
        ]);
        $file = $request->file('file');
        $dir = public_path('uploads/posts');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $name = now()->format('Ymd-His') . '-' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $name);
        return response()->json(['url' => '/uploads/posts/' . $name]);
    }

    public function shareUpdate(Request $request, Post $post)
    {
        $data = $request->validate([
            'platform' => 'required|in:instagram,facebook,whatsapp,x',
            'status' => 'required|in:belum,siap,dibagikan',
            'caption' => 'nullable|string|max:2200',
            'shared_url' => 'nullable|url|max:255',
        ]);
        $share = PostShare::firstOrCreate(
            ['post_id' => $post->id, 'platform' => $data['platform']],
            ['status' => 'belum']
        );
        $share->update([
            'status' => $data['status'],
            'caption' => $data['caption'] ?? $post->caption(),
            'shared_url' => $data['shared_url'] ?? $share->shared_url,
            'shared_at' => $data['status'] === 'dibagikan' ? now() : $share->shared_at,
        ]);
        return back()->with('success', 'Status berbagi diperbarui.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:200',
            'excerpt' => 'nullable|string|max:500',
            'body' => 'required|string',
            'category' => 'nullable|string|max:80',
            'status' => 'required|in:draft,published,scheduled',
            'published_at' => 'nullable|date',
            'cover_image' => 'nullable|string|max:255',
            'author' => 'nullable|string|max:100',
            'hashtags' => 'nullable|string|max:255',
        ]);
    }
}
