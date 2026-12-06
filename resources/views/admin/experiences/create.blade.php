
@extends('layouts.app')

@section('title', 'Add Experience | Admin')

@section('content')
<section class="min-h-screen bg-paper px-6 py-12 lg:px-10">
    <div class="mx-auto max-w-3xl">

        <a href="{{ route('admin.experiences.index') }}"
           class="text-sm font-semibold text-muted hover:text-coral">
            ← Back to Experience
        </a>

        <div class="mb-8 mt-8">
            <p class="font-mono text-xs uppercase tracking-widest text-coral">Portfolio CMS</p>
            <h1 class="mt-2 font-heading text-4xl font-bold text-ink">Add Experience</h1>
            <p class="mt-2 text-muted">Add an internship, apprenticeship or professional role.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.experiences.store') }}" method="POST" enctype="multipart/form-data"
              class="space-y-6 rounded-2xl border border-line bg-white p-6 md:p-8">
            @csrf

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Organization</label>
                <input type="text" name="company" value="{{ old('company') }}" required
                       placeholder="e.g. Softnet Solutions"
                       class="w-full rounded-xl border border-line px-4 py-3 outline-none focus:border-coral">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Position</label>
                <input type="text" name="position" value="{{ old('position') }}" required
                       placeholder="e.g. Mobile Developer"
                       class="w-full rounded-xl border border-line px-4 py-3 outline-none focus:border-coral">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Employment Type</label>
                <select name="type" required
                        class="w-full rounded-xl border border-line px-4 py-3 outline-none focus:border-coral">
                    <option value="Internship" @selected(old('type') === 'Internship')>Internship</option>
                    <option value="Apprenticeship" @selected(old('type') === 'Apprenticeship')>Apprenticeship</option>
                    <option value="Full-time" @selected(old('type') === 'Full-time')>Full-time</option>
                    <option value="Part-time" @selected(old('type') === 'Part-time')>Part-time</option>
                    <option value="Volunteer" @selected(old('type') === 'Volunteer')>Volunteer</option>
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Period</label>
                <input type="text" name="period" value="{{ old('period') }}" required
                       placeholder="e.g. July – September 2024"
                       class="w-full rounded-xl border border-line px-4 py-3 outline-none focus:border-coral">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Description</label>
                <textarea name="description" rows="5" required
                          placeholder="Describe your responsibilities and achievements..."
                          class="w-full rounded-xl border border-line px-4 py-3 outline-none focus:border-coral">{{ old('description') }}</textarea>
            </div>

       <div>
    <label for="logo" class="mb-2 block text-sm font-medium text-ink">
        Company Logo
    </label>

    <input
        type="file"
        id="logo"
        name="logo"
        accept="image/png,image/jpeg,image/webp,image/svg+xml"
        class="w-full rounded-lg border border-line bg-white px-4 py-3 text-ink"
    >

    <p class="mt-2 text-xs text-muted">
        Upload PNG, JPG, WEBP or SVG. Maximum size: 2 MB.
    </p>

    @error('logo')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Display Order</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                       class="w-full rounded-xl border border-line px-4 py-3 outline-none focus:border-coral">
                <p class="mt-2 text-xs text-muted">Lower numbers appear first.</p>
            </div>

            <label class="flex items-center gap-3 text-sm text-ink">
                <input type="checkbox" name="is_visible" value="1"
                       @checked(old('is_visible', true)) class="h-4 w-4 accent-[#E98A69]">
                Publish this experience on my portfolio
            </label>

            <button type="submit"
                    class="w-full rounded-full bg-ink px-6 py-4 font-semibold text-white transition hover:bg-coral">
                Save Experience
            </button>
        </form>
    </div>
</section>
@endsection
