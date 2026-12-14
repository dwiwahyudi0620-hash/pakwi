<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SharedFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SharedFileController extends Controller
{
    public const MAX_SIZE_KB = 102400; // 100 MB

    public const ALLOWED_MIMES = 'apk,zip,pdf,doc,docx,xls,xlsx,ppt,pptx,txt,jpg,jpeg,png,gif,webp,mp4,mp3';

    public function index(Request $request)
    {
        $query = SharedFile::orderBy('sort_order')->orderByDesc('created_at');
        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('visible')) {
            $query->where('show_on_frontpage', $request->visible === '1');
        }
        return view('admin.files.index', [
            'files' => $query->paginate(15)->withQueryString(),
            'categories' => SharedFile::select('category')->distinct()->orderBy('category')->pluck('category')->filter()->values(),
        ]);
    }

    public function create()
    {
        return view('admin.files.form', [
            'file' => new SharedFile(['show_on_frontpage' => false, 'sort_order' => 0]),
            'categories' => $this->categoryOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $uploaded = $request->file('file');
        $data['file_path'] = $uploaded->store('shared-files', 'local');
        $data['original_name'] = $uploaded->getClientOriginalName();
        $data['mime_type'] = $uploaded->getMimeType();
        $data['size'] = $uploaded->getSize();
        $data['slug'] = SharedFile::uniqueSlug($data['title']);
        $data['show_on_frontpage'] = $request->boolean('show_on_frontpage');
        SharedFile::create($data);
        return redirect()->route('admin.files.index')->with('success', 'Berkas berhasil diunggah.');
    }

    public function edit(SharedFile $file)
    {
        return view('admin.files.form', [
            'file' => $file,
            'categories' => $this->categoryOptions(),
        ]);
    }

    public function update(Request $request, SharedFile $file)
    {
        $data = $this->validated($request, false);
        if ($request->hasFile('file')) {
            $uploaded = $request->file('file');
            Storage::disk('local')->delete($file->file_path);
            $data['file_path'] = $uploaded->store('shared-files', 'local');
            $data['original_name'] = $uploaded->getClientOriginalName();
            $data['mime_type'] = $uploaded->getMimeType();
            $data['size'] = $uploaded->getSize();
        }
        $data['slug'] = SharedFile::uniqueSlug($data['title'], $file->id);
        $data['show_on_frontpage'] = $request->boolean('show_on_frontpage');
        $file->update($data);
        return redirect()->route('admin.files.index')->with('success', 'Berkas diperbarui.');
    }

    public function destroy(SharedFile $file)
    {
        Storage::disk('local')->delete($file->file_path);
        $file->delete();
        return redirect()->route('admin.files.index')->with('success', 'Berkas dihapus beserta file-nya.');
    }

    protected function validated(Request $request, bool $fileRequired): array
    {
        $fileRule = ($fileRequired ? 'required' : 'nullable')
            . '|file|max:' . static::MAX_SIZE_KB . '|mimes:' . static::ALLOWED_MIMES;
        return $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'category' => 'nullable|string|max:80',
            'file' => $fileRule,
            'sort_order' => 'nullable|integer|min:0',
        ]);
    }

    protected function categoryOptions()
    {
        return SharedFile::select('category')->distinct()->orderBy('category')->pluck('category')->filter()->values();
    }
}
