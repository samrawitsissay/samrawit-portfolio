<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('sort_order')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateProject($request);

        $validated['slug'] = $this->uniqueSlug($validated['name']);
        $validated['technologies'] = $this->parseTechnologies(
            $request->input('technologies_text', '')
        );
        $validated['is_visible'] = $request->boolean('is_visible');

        unset($validated['technologies_text']);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')
                ->store('projects', 'public');
        }

        Project::create($validated);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project created successfully.');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $this->validateProject($request, $project);

        $validated['slug'] = $this->uniqueSlug(
            $validated['name'],
            $project->id
        );

        $validated['technologies'] = $this->parseTechnologies(
            $request->input('technologies_text', '')
        );

        $validated['is_visible'] = $request->boolean('is_visible');

        unset($validated['technologies_text']);

        if ($request->hasFile('image')) {
            // Delete only previously uploaded project images.
            // Keep the original images in public/images/projects.
            if (
                $project->image_path &&
                str_starts_with($project->image_path, 'projects/')
            ) {
                Storage::disk('public')->delete($project->image_path);
            }

            $validated['image_path'] = $request->file('image')
                ->store('projects', 'public');
        }

        $project->update($validated);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        // Do not delete the original images stored in public/images/projects.
        if (
            $project->image_path &&
            str_starts_with($project->image_path, 'projects/')
        ) {
            Storage::disk('public')->delete($project->image_path);
        }

        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project deleted successfully.');
    }

    private function validateProject(Request $request, ?Project $project = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:5000'],
            'technologies_text' => ['required', 'string', 'max:1000'],
            'project_type' => ['nullable', 'string', 'max:100'],
            'symbol' => ['nullable', 'string', 'max:30'],
            'theme' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'max:4096'],
            'github_url' => ['nullable', 'url', 'max:2048'],
            'live_url' => ['nullable', 'url', 'max:2048'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_visible' => ['nullable', 'boolean'],
        ]);
    }

    private function parseTechnologies(string $technologies): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $technologies)),
            fn ($technology) => $technology !== ''
        ));
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 2;

        while (
            Project::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
