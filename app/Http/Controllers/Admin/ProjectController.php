<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::orderBy('sort_order')->orderBy('title');
        if ($request->filled('kind')) {
            $query->where('kind', $request->kind);
        }
        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }
        return view('admin.projects.index', [
            'projects' => $query->paginate(15)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('admin.projects.form', ['project' => new Project(['kind' => 'app', 'status' => 'online'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = Str::slug($data['title']);
        $data['featured'] = $request->boolean('featured');
        $data['is_public'] = $request->boolean('is_public');
        Project::create($data);
        return redirect()->route('admin.projects.index')->with('success', 'Proyek/aplikasi ditambahkan.');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.form', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $this->validated($request, $project->id);
        $data['slug'] = Str::slug($data['title']);
        $data['featured'] = $request->boolean('featured');
        $data['is_public'] = $request->boolean('is_public');
        $project->update($data);
        return redirect()->route('admin.projects.index')->with('success', 'Proyek/aplikasi diperbarui.');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Proyek/aplikasi dihapus.');
    }

    protected function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => 'required|string|max:150',
            'kind' => 'required|in:app,portfolio',
            'category' => 'nullable|string|max:80',
            'description' => 'required|string|max:1000',
            'body' => 'nullable|string',
            'url' => 'nullable|url|max:255',
            'repo_url' => 'nullable|url|max:255',
            'year' => 'nullable|string|max:20',
            'role' => 'nullable|string|max:100',
            'tech' => 'nullable|string|max:200',
            'impact' => 'nullable|string|max:255',
            'status' => 'required|in:online,beta,internal,development',
            'platform' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'icon' => 'nullable|string|max:40',
            'image' => 'nullable|string|max:255',
        ]);
    }
}
