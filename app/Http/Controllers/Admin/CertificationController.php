<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CertificationController extends Controller
{
    public function index()
    {
        $certifications = Certification::orderBy('sort_order')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.certifications.index', compact('certifications'));
    }

    public function create()
    {
        return view('admin.certifications.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'issuer' => 'required|string|max:255',
            'category' => 'required|in:Certification,Course,Training,Bootcamp',
            'issue_date' => 'nullable|date',
            'description' => 'nullable|string',
            'credential_id' => 'nullable|string|max:255',
            'credential_url' => 'nullable|url|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'is_visible' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('certifications', 'public');
        }

        $validated['is_visible'] = $request->boolean('is_visible');

        Certification::create($validated);

        return redirect()->route('admin.certifications.index')
            ->with('success', 'Certification added successfully.');
    }

    public function edit(Certification $certification)
    {
        return view('admin.certifications.edit', compact('certification'));
    }

    public function update(Request $request, Certification $certification)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'issuer' => 'required|string|max:255',
            'category' => 'required|in:Certification,Course,Training,Bootcamp',
            'issue_date' => 'nullable|date',
            'description' => 'nullable|string',
            'credential_id' => 'nullable|string|max:255',
            'credential_url' => 'nullable|url|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'is_visible' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            if (
                $certification->image &&
                str_starts_with($certification->image, 'certifications/')
            ) {
                Storage::disk('public')->delete($certification->image);
            }

            $validated['image'] = $request->file('image')
                ->store('certifications', 'public');
        } else {
            unset($validated['image']);
        }

        $validated['is_visible'] = $request->boolean('is_visible');

        $certification->update($validated);

        return redirect()->route('admin.certifications.index')
            ->with('success', 'Certification updated successfully.');
    }

    public function destroy(Certification $certification)
    {
        if (
            $certification->image &&
            str_starts_with($certification->image, 'certifications/')
        ) {
            Storage::disk('public')->delete($certification->image);
        }

        $certification->delete();

        return redirect()->route('admin.certifications.index')
            ->with('success', 'Certification deleted successfully.');
    }
}
