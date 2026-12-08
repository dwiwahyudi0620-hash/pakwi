<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiGeneration;
use App\Models\Post;
use App\Models\PostShare;
use App\Models\Setting;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AiController extends Controller
{
    public function index()
    {
        return view('admin.ai.index', [
            'configured' => GeminiService::configured(),
            'keyHint' => GeminiService::keyHint(),
            'model' => config('services.gemini.model'),
            'generations' => AiGeneration::latest()->take(10)->get(),
        ]);
    }

    public function generate(Request $request)
    {
        $data = $request->validate([
            'topic' => 'required|string|max:200',
            'points' => 'required|string|max:3000',
            'style' => 'nullable|in:formal,santai',
            'length' => 'nullable|in:singkat,sedang,panjang',
        ]);

        $result = GeminiService::generateNewsDraft(
            $data['topic'],
            $data['points'],
            $data['style'] ?? Setting::get('ai_style', 'formal'),
            $data['length'] ?? Setting::get('ai_length', 'sedang')
        );

        if (! ($result['ok'] ?? false)) {
            AiGeneration::create([
                'topic' => $data['topic'],
                'points' => $data['points'],
                'model' => config('services.gemini.model'),
                'status' => 'failed',
                'result_summary' => $result['error'] ?? 'Gagal.',
            ]);
            return back()->withInput()->with('error', $result['error'] ?? 'Gagal membuat draf.');
        }

        $generation = AiGeneration::create([
            'topic' => $data['topic'],
            'points' => $data['points'],
            'model' => config('services.gemini.model'),
            'status' => 'draft',
            'result_summary' => $result['excerpt'] ?? Str::limit(strip_tags($result['body'] ?? ''), 160),
        ]);

        // Simpan draf otomatis sebagai Post berstatus draft untuk direview
        $post = Post::create([
            'title' => $result['title'] ?? $data['topic'],
            'slug' => Str::slug($result['title'] ?? $data['topic']) . '-' . $generation->id,
            'excerpt' => $result['excerpt'],
            'body' => $result['body'] ?? '',
            'category' => 'Berita',
            'status' => 'draft',
            'author' => 'Dwi Wahyudi',
            'ai_generated' => true,
            'ai_topic' => $data['topic'],
            'ai_model' => config('services.gemini.model'),
            'hashtags' => $result['hashtags'] ?? null,
        ]);
        PostShare::ensureFor($post);
        $generation->update(['post_id' => $post->id]);

        return redirect()->route('admin.posts.edit', $post)
            ->with('success', 'Draf AI dibuat dan disimpan sebagai DRAF. Silakan review dan edit sebelum diterbitkan.');
    }
}
