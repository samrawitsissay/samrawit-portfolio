
@extends('layouts.app')

@section('title', 'Add Project | Admin')

@section('content')
<section class="min-h-screen bg-paper px-6 py-12 lg:px-10">
    <div class="mx-auto max-w-3xl">

        <div class="mb-10">
            <p class="mb-2 font-mono text-xs uppercase tracking-widest text-coral">
                Portfolio CMS
            </p>
            <h1 class="font-heading text-4xl font-bold text-ink">Add Project</h1>
            <p class="mt-2 text-muted">Add a new project to your portfolio.</p>
        </div>

        @if($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
                <p class="font-semibold">Please fix the following errors:</p>
                <ul class="mt-2 list-inside list-disc text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.projects.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6 rounded-2xl border border-line bg-white p-6 sm:p-8">
            @csrf

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Project Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full rounded-xl border border-line px-4 py-3 outline-none focus:border-coral">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Category *</label>
                <select name="category" required
                        class="w-full rounded-xl border border-line bg-white px-4 py-3 outline-none focus:border-coral">
                    <option value="">Select category</option>
                    @foreach(['Mobile Apps', 'Web Applications', 'AI & Machine Learning', 'Backend & APIs', 'Experiments', 'IoT & Embedded Systems'] as $category)
                        <option value="{{ $category }}" @selected(old('category') === $category)>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Description *</label>
                <textarea name="description" rows="4" required
                          class="w-full rounded-xl border border-line px-4 py-3 outline-none focus:border-coral">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Technologies *</label>
                <textarea name="technologies_text" rows="3" required
                          placeholder="Enter one technology per line&#10;Laravel&#10;Vue 3&#10;MySQL"
                          class="w-full rounded-xl border border-line px-4 py-3 outline-none focus:border-coral">{{ old('technologies_text') }}</textarea>
                <p class="mt-1 text-xs text-muted">Enter one technology per line.</p>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Project Type</label>
                <input type="text" name="project_type" value="{{ old('project_type') }}"
                       placeholder="FULL-STACK PLATFORM"
                       class="w-full rounded-xl border border-line px-4 py-3 outline-none focus:border-coral">
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-ink">Symbol</label>
                    <input type="text" name="symbol" value="{{ old('symbol') }}"
                           placeholder="e.g. AI"
                           class="w-full rounded-xl border border-line px-4 py-3 outline-none focus:border-coral">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-ink">Sort Order *</label>
                    <input type="number" name="sort_order" min="0" value="{{ old('sort_order', 9) }}" required
                           class="w-full rounded-xl border border-line px-4 py-3 outline-none focus:border-coral">
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Theme CSS Class</label>
                <input type="text" name="theme" value="{{ old('theme', 'bg-coral/10') }}"
                       placeholder="bg-coral/10"
                       class="w-full rounded-xl border border-line px-4 py-3 outline-none focus:border-coral">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Project Image</label>
                <input type="file" name="image" accept="image/*"
                       class="w-full rounded-xl border border-line px-4 py-3 text-sm">
                <p class="mt-1 text-xs text-muted">Optional. Maximum size: 4 MB.</p>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">GitHub URL</label>
                <input type="url" name="github_url" value="{{ old('github_url') }}"
                       placeholder="https://github.com/username/repository"
                       class="w-full rounded-xl border border-line px-4 py-3 outline-none focus:border-coral">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Live Project URL</label>
                <input type="url" name="live_url" value="{{ old('live_url') }}"
                       placeholder="https://example.com"
                       class="w-full rounded-xl border border-line px-4 py-3 outline-none focus:border-coral">
            </div>

            <label class="flex items-center gap-3 text-sm text-ink">
                <input type="checkbox" name="is_visible" value="1" checked
                       class="h-4 w-4 accent-coral">
                Publish this project on my portfolio
            </label>

            <div class="flex flex-wrap gap-3 pt-4">
                <button type="submit"
                        class="rounded-full bg-ink px-7 py-3 text-sm font-semibold text-white transition hover:bg-coral">
                    Save Project
                </button>

                <a href="{{ route('admin.projects.index') }}"
                   class="rounded-full border border-line px-7 py-3 text-sm font-semibold text-ink transition hover:bg-paper">
                    Cancel
                </a>
            </div>
        </form>

    </div>
</section>
@endsection
