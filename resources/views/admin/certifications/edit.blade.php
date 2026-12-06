
@extends('layouts.app')

@section('title', 'Edit Certification | Admin')

@section('content')
<section class="min-h-screen bg-paper px-6 py-12 lg:px-10">
    <div class="mx-auto max-w-4xl">

        {{-- Page Header --}}
        <div class="mb-8">
            <a href="{{ route('admin.certifications.index') }}"
               class="text-sm font-semibold text-muted transition hover:text-coral">
                ← Back to Certifications
            </a>

            <p class="mt-8 mb-2 font-mono text-xs uppercase tracking-[0.2em] text-coral">
                Portfolio Management
            </p>

            <h1 class="font-heading text-3xl font-bold text-ink sm:text-4xl">
                Edit Certification
            </h1>

            <p class="mt-2 text-sm text-muted">
                Update your certification, course or training details.
            </p>
        </div>

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                <p class="mb-2 font-semibold">Please correct the following errors:</p>

                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Edit Form --}}
        <form action="{{ route('admin.certifications.update', $certification) }}"
              method="POST"
              enctype="multipart/form-data"
              class="rounded-2xl border border-line bg-white p-6 shadow-sm sm:p-8">

            @csrf
            @method('PUT')

            <div class="grid gap-6 sm:grid-cols-2">

                {{-- Title --}}
                <div class="sm:col-span-2">
                    <label for="title" class="mb-2 block text-sm font-semibold text-ink">
                        Certification / Course Title *
                    </label>

                    <input type="text"
                           id="title"
                           name="title"
                           value="{{ old('title', $certification->title) }}"
                           required
                           class="w-full rounded-xl border border-line bg-paper/40 px-4 py-3 text-sm outline-none transition focus:border-coral focus:ring-2 focus:ring-coral/20">
                </div>

                {{-- Issuer --}}
                <div>
                    <label for="issuer" class="mb-2 block text-sm font-semibold text-ink">
                        Issuing Organization *
                    </label>

                    <input type="text"
                           id="issuer"
                           name="issuer"
                           value="{{ old('issuer', $certification->issuer) }}"
                           required
                           class="w-full rounded-xl border border-line bg-paper/40 px-4 py-3 text-sm outline-none transition focus:border-coral focus:ring-2 focus:ring-coral/20">
                </div>

                {{-- Category --}}
                <div>
                    <label for="category" class="mb-2 block text-sm font-semibold text-ink">
                        Category *
                    </label>

                    <select id="category"
                            name="category"
                            required
                            class="w-full rounded-xl border border-line bg-paper/40 px-4 py-3 text-sm outline-none transition focus:border-coral focus:ring-2 focus:ring-coral/20">

                        @foreach (['Certification', 'Course', 'Training', 'Bootcamp'] as $category)
                            <option value="{{ $category }}"
                                {{ old('category', $certification->category) === $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- Issue Date --}}
                <div>
                    <label for="issue_date" class="mb-2 block text-sm font-semibold text-ink">
                        Issue Date
                    </label>

                    <input type="date"
                           id="issue_date"
                           name="issue_date"
                           value="{{ old('issue_date', $certification->issue_date?->format('Y-m-d')) }}"
                           class="w-full rounded-xl border border-line bg-paper/40 px-4 py-3 text-sm outline-none transition focus:border-coral focus:ring-2 focus:ring-coral/20">
                </div>

                {{-- Credential ID --}}
                <div>
                    <label for="credential_id" class="mb-2 block text-sm font-semibold text-ink">
                        Credential ID
                    </label>

                    <input type="text"
                           id="credential_id"
                           name="credential_id"
                           value="{{ old('credential_id', $certification->credential_id) }}"
                           class="w-full rounded-xl border border-line bg-paper/40 px-4 py-3 text-sm outline-none transition focus:border-coral focus:ring-2 focus:ring-coral/20">
                </div>

                {{-- Credential URL --}}
                <div class="sm:col-span-2">
                    <label for="credential_url" class="mb-2 block text-sm font-semibold text-ink">
                        Credential Verification URL
                    </label>

                    <input type="url"
                           id="credential_url"
                           name="credential_url"
                           value="{{ old('credential_url', $certification->credential_url) }}"
                           placeholder="https://example.com/verify"
                           class="w-full rounded-xl border border-line bg-paper/40 px-4 py-3 text-sm outline-none transition focus:border-coral focus:ring-2 focus:ring-coral/20">
                </div>

                {{-- Description --}}
                <div class="sm:col-span-2">
                    <label for="description" class="mb-2 block text-sm font-semibold text-ink">
                        Description
                    </label>

                    <textarea id="description"
                              name="description"
                              rows="4"
                              class="w-full rounded-xl border border-line bg-paper/40 px-4 py-3 text-sm outline-none transition focus:border-coral focus:ring-2 focus:ring-coral/20">{{ old('description', $certification->description) }}</textarea>
                </div>

                {{-- Existing Image --}}
                <div class="sm:col-span-2">
                    <label class="mb-3 block text-sm font-semibold text-ink">
                        Current Certificate Image
                    </label>

                    @if ($certification->image)
                        <img src="{{ asset('storage/' . $certification->image) }}"
                             alt="{{ $certification->title }}"
                             class="mb-4 h-40 w-auto rounded-xl border border-line object-contain bg-paper p-2">
                    @else
                        <p class="mb-4 text-sm text-muted">
                            No certificate image uploaded.
                        </p>
                    @endif

                    <label for="image" class="mb-2 block text-sm font-semibold text-ink">
                        Replace Certificate Image
                    </label>

                    <input type="file"
                           id="image"
                           name="image"
                           accept=".jpg,.jpeg,.png,.webp"
                           class="w-full rounded-xl border border-line bg-paper/40 px-4 py-3 text-sm file:mr-4 file:rounded-lg file:border-0 file:bg-coral file:px-4 file:py-2 file:font-semibold file:text-ink">

                    <p class="mt-2 text-xs text-muted">
                        Leave empty to keep the current image. JPG, PNG or WEBP, maximum 2 MB.
                    </p>
                </div>

                {{-- Sort Order --}}
                <div>
                    <label for="sort_order" class="mb-2 block text-sm font-semibold text-ink">
                        Display Order
                    </label>

                    <input type="number"
                           id="sort_order"
                           name="sort_order"
                           min="0"
                           value="{{ old('sort_order', $certification->sort_order) }}"
                           class="w-full rounded-xl border border-line bg-paper/40 px-4 py-3 text-sm outline-none transition focus:border-coral focus:ring-2 focus:ring-coral/20">

                    <p class="mt-1 text-xs text-muted">
                        Lower numbers appear first.
                    </p>
                </div>

                {{-- Visibility --}}
                <div class="flex items-center gap-3 sm:pt-8">
                    <input type="checkbox"
                           id="is_visible"
                           name="is_visible"
                           value="1"
                           {{ old('is_visible', $certification->is_visible) ? 'checked' : '' }}
                           class="h-5 w-5 accent-[#E98A69]">

                    <label for="is_visible" class="text-sm font-semibold text-ink">
                        Show on public portfolio
                    </label>
                </div>

            </div>

            {{-- Buttons --}}
            <div class="mt-8 flex flex-col-reverse gap-3 border-t border-line pt-6 sm:flex-row sm:justify-end">

                <a href="{{ route('admin.certifications.index') }}"
                   class="inline-flex items-center justify-center rounded-full border border-line px-6 py-3 text-sm font-semibold text-ink transition hover:bg-paper">
                    Cancel
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center rounded-full bg-coral px-7 py-3 text-sm font-semibold text-ink transition hover:bg-ink hover:text-white">
                    Update Certification
                </button>

            </div>

        </form>
    </div>
</section>
@endsection
