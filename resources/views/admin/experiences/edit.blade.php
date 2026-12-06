
@extends('layouts.app')

@section('title', 'Edit Experience | Admin')

@section('content')
<section class="min-h-screen bg-paper px-6 py-12 lg:px-10">
    <div class="mx-auto max-w-3xl">

        <a href="{{ route('admin.experiences.index') }}"
           class="text-sm font-semibold text-muted hover:text-coral">
            ← Back to Experience
        </a>

        <div class="mb-8 mt-8">
            <p class="font-mono text-xs uppercase tracking-widest text-coral">Portfolio CMS</p>
            <h1 class="mt-2 font-heading text-4xl font-bold text-ink">Edit Experience</h1>
            <p class="mt-2 text-muted">Update {{ $experience->company }} details.</p>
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

        <form action="{{ route('admin.experiences.update', $experience) }}"
              method="POST"
              class="space-y-6 rounded-2xl border border-line bg-white p-6 md:p-8">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Organization</label>
                <input type="text" name="company"
                       value="{{ old('company', $experience->company) }}" required
                       class="w-full rounded-xl border border-line px-4 py-3 outline-none focus:border-coral">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Position</label>
                <input type="text" name="position"
                       value="{{ old('position', $experience->position) }}" required
                       class="w-full rounded-xl border border-line px-4 py-3 outline-none focus:border-coral">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Employment Type</label>
                <select name="type" required
                        class="w-full rounded-xl border border-line px-4 py-3 outline-none focus:border-coral">
                    @foreach (['Internship', 'Apprenticeship', 'Full-time', 'Part-time', 'Volunteer'] as $type)
                        <option value="{{ $type }}"
                            @selected(old('type', $experience->type) === $type)>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Period</label>
                <input type="text" name="period"
                       value="{{ old('period', $experience->period) }}" required
                       class="w-full rounded-xl border border-line px-4 py-3 outline-none focus:border-coral">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Description</label>
                <textarea name="description" rows="5" required
                          class="w-full rounded-xl border border-line px-4 py-3 outline-none focus:border-coral">{{ old('description', $experience->description) }}</textarea>
            </div>

           <div>
    <label class="mb-2 block text-sm font-medium text-ink">
        Company Logo
    </label>

    @if ($experience->logo)
        <div class="mb-4">
            <img
    src="{{ str_starts_with($experience->logo, 'experiences/')
        ? asset('storage/' . $experience->logo)
        : asset('images/' . $experience->logo) }}"
    alt="{{ $experience->company }} logo"
    class="h-14 w-14 rounded-xl bg-white object-contain p-2"
    loading="lazy"
>
            <p class="mt-2 text-xs text-muted">Current logo</p>
        </div>
    @endif

    <input
        type="file"
        name="logo"
        accept="image/png,image/jpeg,image/webp,image/svg+xml"
        class="w-full rounded-lg border border-line bg-white px-4 py-3 text-ink"
    >

    <p class="mt-2 text-xs text-muted">
        Leave empty to keep the current logo.
    </p>

    @error('logo')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-ink">Display Order</label>
                <input type="number" name="sort_order" min="0"
                       value="{{ old('sort_order', $experience->sort_order) }}"
                       class="w-full rounded-xl border border-line px-4 py-3 outline-none focus:border-coral">
            </div>

            <label class="flex items-center gap-3 text-sm text-ink">
                <input type="checkbox" name="is_visible" value="1"
                       @checked(old('is_visible', $experience->is_visible))
                       class="h-4 w-4 accent-[#E98A69]">
                Publish this experience on my portfolio
            </label>

            <button type="submit"
                    class="w-full rounded-full bg-ink px-6 py-4 font-semibold text-white transition hover:bg-coral">
                Update Experience
            </button>
        </form>
    </div>
</section>
@endsection
