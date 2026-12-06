<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExperienceController extends Controller
{
    public function index()
    {
        $experiences = Experience::orderBy('sort_order')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.experiences.index', compact('experiences'));
    }

    public function create()
    {
        return view('admin.experiences.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'type' => 'required|in:Internship,Apprenticeship,Full-time,Part-time,Volunteer',
            'period' => 'required|string|max:255',
            'description' => 'required|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'is_visible' => 'nullable|boolean',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')
                ->store('experiences', 'public');
        }

        $validated['is_visible'] = $request->boolean('is_visible');

        Experience::create($validated);

        return redirect()
            ->route('admin.experiences.index')
            ->with('success', 'Experience added successfully.');
    }

    public function edit(Experience $experience)
    {
        return view('admin.experiences.edit', compact('experience'));
    }

    public function update(Request $request, Experience $experience)
    {
        $validated = $request->validate([
            'company' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'type' => 'required|in:Internship,Apprenticeship,Full-time,Part-time,Volunteer',
            'period' => 'required|string|max:255',
            'description' => 'required|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'is_visible' => 'nullable|boolean',
        ]);

        // Replace the old uploaded logo only if a new one is selected.
        if ($request->hasFile('logo')) {
            if (
                $experience->logo &&
                str_starts_with($experience->logo, 'experiences/')
            ) {
                Storage::disk('public')->delete($experience->logo);
            }

            $validated['logo'] = $request->file('logo')
                ->store('experiences', 'public');
        } else {
            unset($validated['logo']);
        }

        $validated['is_visible'] = $request->boolean('is_visible');

        $experience->update($validated);

        return redirect()
            ->route('admin.experiences.index')
            ->with('success', 'Experience updated successfully.');
    }

    public function destroy(Experience $experience)
    {
        // Delete uploaded logo, but preserve existing images in public/images.
        if (
            $experience->logo &&
            str_starts_with($experience->logo, 'experiences/')
        ) {
            Storage::disk('public')->delete($experience->logo);
        }

        $experience->delete();

        return redirect()
            ->route('admin.experiences.index')
            ->with('success', 'Experience deleted successfully.');
    }
}
