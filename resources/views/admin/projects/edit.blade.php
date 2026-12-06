@extends('layouts.app')

@section('title', 'Edit Project | Admin')

@section('content')
<section class="min-h-screen bg-paper px-6 py-12">
    <div class="mx-auto max-w-4xl">

        <div class="mb-8">
            <p class="font-mono text-xs uppercase tracking-widest text-coral">
                Portfolio CMS
            </p>
            <h1 class="mt-2 font-heading text-4xl font-bold text-ink">
                Edit Project
            </h1>
            <p class="mt-2 text-sm text-muted">
                Update {{ $project->name }}.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="mb-2 font-semibold">Please fix the following errors:</p>
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('admin.projects.update', $project) }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6 rounded-2xl border border-line bg-white p-6 md:p-8"
        >
            @csrf
            @method('PUT')

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Project Name *</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $project->name) }}"
                    required
                    class="w-full rounded-xl border border-line px-4 py-3 text-ink outline-none focus:border-coral"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Category *</label>
                <select
                    name="category"
                    required
                    class="w-full rounded-xl border border-line bg-white px-4 py-3 text-ink outline-none focus:border-coral"
                >
                    @foreach (['Mobile Apps', 'Web Applications', 'AI & Machine Learning', 'Backend & APIs', 'Experiments'] as $category)
                        <option
                            value="{{ $category }}"
                            @selected(old('category', $project->category) === $category)
                        >
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Description *</label>
                <textarea
                    name="description"
                    rows="5"
                    required
                    class="w-full rounded-xl border border-line px-4 py-3 text-ink outline-none focus:border-coral"
                >{{ old('description', $project->description) }}</textarea>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">
                    Technologies * <span class="font-normal text-muted">(one per line)</span>
                </label>
                <textarea
                    name="technologies_text"
                    rows="4"
                    required
                    class="w-full rounded-xl border border-line px-4 py-3 text-ink outline-none focus:border-coral"
                >{{ old('technologies_text', implode("\n", $project->technologies ?? [])) }}</textarea>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-ink">Project Type</label>
                    <input
                        type="text"
                        name="project_type"
                        value="{{ old('project_type', $project->project_type) }}"
                        class="w-full rounded-xl border border-line px-4 py-3 text-ink outline-none focus:border-coral"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-ink">Symbol</label>
                    <input
                        type="text"
                        name="symbol"
                        value="{{ old('symbol', $project->symbol) }}"
                        class="w-full rounded-xl border border-line px-4 py-3 text-ink outline-none focus:border-coral"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-ink">Sort Order *</label>
                    <input
                        type="number"
                        name="sort_order"
                        min="0"
                        value="{{ old('sort_order', $project->sort_order) }}"
                        required
                        class="w-full rounded-xl border border-line px-4 py-3 text-ink outline-none focus:border-coral"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-ink">Theme</label>
                    <input
                        type="text"
                        name="theme"
                        value="{{ old('theme', $project->theme) }}"
                        class="w-full rounded-xl border border-line px-4 py-3 text-ink outline-none focus:border-coral"
                    >
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Project Image</label>

                @if ($project->image_path)
                    <div class="mb-3">
                        <p class="mb-2 text-xs text-muted">Current image:</p>
                        <img
                            src="{{ str_starts_with($project->image_path, 'images/') ? asset($project->image_path) : \Illuminate\Support\Facades\Storage::url($project->image_path) }}"
                            alt="{{ $project->name }}"
                            class="h-40 w-full rounded-xl border border-line object-cover"
                        >
                    </div>
                @endif

                <input
                    type="file"
                    name="image"
                    accept="image/*"
                    class="w-full rounded-xl border border-line px-4 py-3 text-sm text-ink"
                >
                <p class="mt-2 text-xs text-muted">
                    Leave this empty to keep the current image. Maximum size: 4 MB.
                </p>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-ink">GitHub URL</label>
                    <input
                        type="url"
                        name="github_url"
                        value="{{ old('github_url', $project->github_url) }}"
                        placeholder="https://github.com/..."
                        class="w-full rounded-xl border border-line px-4 py-3 text-ink outline-none focus:border-coral"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-ink">Live Demo URL</label>
                    <input
                        type="url"
                        name="live_url"
                        value="{{ old('live_url', $project->live_url) }}"
                        placeholder="https://..."
                        class="w-full rounded-xl border border-line px-4 py-3 text-ink outline-none focus:border-coral"
                    >
                </div>
            </div>

            <label class="flex items-center gap-3 text-sm font-medium text-ink">
                <input
                    type="checkbox"
                    name="is_visible"
                    value="1"
                    @checked(old('is_visible', $project->is_visible))
                    class="h-4 w-4 rounded border-line text-coral focus:ring-coral"
                >
                Show this project on the public portfolio
            </label>

            <div class="flex flex-wrap gap-3 border-t border-line pt-6">
                <button
                    type="submit"
                    class="rounded-full bg-ink px-7 py-3 text-sm font-semibold text-white transition hover:bg-coral"
                >
                    Save Changes
                </button>

                <a
                    href="{{ route('admin.projects.index') }}"
                    class="rounded-full border border-line px-7 py-3 text-sm font-semibold text-ink transition hover:border-ink"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>
</section>
@endsection