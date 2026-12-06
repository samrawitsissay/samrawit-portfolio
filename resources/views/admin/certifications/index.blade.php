
@extends('layouts.app')

@section('title', 'Certifications | Admin')

@section('content')
<section class="min-h-screen bg-paper px-6 py-12 lg:px-10">
    <div class="mx-auto max-w-7xl">

        {{-- Page Header --}}
        <div class="mb-10 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
            <div>
                <p class="mb-2 font-mono text-xs uppercase tracking-[0.2em] text-coral">
                    Portfolio Management
                </p>

                <h1 class="font-heading text-3xl font-bold text-ink sm:text-4xl">
                    Certifications & Courses
                </h1>

                <p class="mt-2 text-sm text-muted">
                    Manage your certificates, courses, training and credentials.
                </p>
            </div>

            <a href="{{ route('admin.certifications.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-full bg-coral px-6 py-3 text-sm font-semibold text-ink transition hover:bg-ink hover:text-white">
                <span class="text-lg">+</span>
                Add Certification
            </a>
        </div>

        {{-- Success Message --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- Validation / Error Message --}}
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                Please check the form for errors.
            </div>
        @endif

        {{-- Statistics --}}
        <div class="mb-8 grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-line bg-white p-6">
                <p class="text-sm text-muted">Total Records</p>
                <p class="mt-2 font-heading text-3xl font-bold text-ink">
                    {{ $certifications->count() }}
                </p>
            </div>

            <div class="rounded-2xl border border-line bg-white p-6">
                <p class="text-sm text-muted">Visible</p>
                <p class="mt-2 font-heading text-3xl font-bold text-ink">
                    {{ $certifications->where('is_visible', true)->count() }}
                </p>
            </div>

            <div class="rounded-2xl border border-line bg-white p-6">
                <p class="text-sm text-muted">Hidden</p>
                <p class="mt-2 font-heading text-3xl font-bold text-ink">
                    {{ $certifications->where('is_visible', false)->count() }}
                </p>
            </div>
        </div>

        {{-- Certifications Table --}}
        <div class="overflow-hidden rounded-2xl border border-line bg-white">

            <div class="border-b border-line px-6 py-5">
                <h2 class="font-heading text-lg font-bold text-ink">
                    All Certifications
                </h2>
                <p class="mt-1 text-sm text-muted">
                    Your saved credentials and learning records.
                </p>
            </div>

            @if ($certifications->isEmpty())
                <div class="px-6 py-16 text-center">
                    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-paper text-2xl">
                        <span>🏆</span>
                    </div>

                    <h3 class="font-heading text-lg font-bold text-ink">
                        No certifications yet
                    </h3>

                    <p class="mt-2 text-sm text-muted">
                        Add your first certification or course to get started.
                    </p>

                    <a href="{{ route('admin.certifications.create') }}"
                       class="mt-5 inline-flex rounded-full bg-coral px-5 py-2.5 text-sm font-semibold text-ink hover:bg-ink hover:text-white">
                        Add Certification
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[850px] text-left">
                        <thead class="bg-paper/70">
                            <tr class="text-xs uppercase tracking-wider text-muted">
                                <th class="px-6 py-4 font-semibold">Certificate</th>
                                <th class="px-6 py-4 font-semibold">Issuer</th>
                                <th class="px-6 py-4 font-semibold">Category</th>
                                <th class="px-6 py-4 font-semibold">Issue Date</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 text-right font-semibold">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-line">
                            @foreach ($certifications as $certification)
                                <tr class="transition hover:bg-paper/40">

                                    {{-- Certificate --}}
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            @if ($certification->image)
                                                <img
                                                    src="{{ asset('storage/' . $certification->image) }}"
                                                    alt="{{ $certification->title }}"
                                                    class="h-12 w-12 rounded-lg border border-line object-cover"
                                                >
                                            @else
                                                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-paper text-xl">
                                                    🏆
                                                </div>
                                            @endif

                                            <div>
                                                <p class="font-semibold text-ink">
                                                    {{ $certification->title }}
                                                </p>

                                                @if ($certification->credential_id)
                                                    <p class="mt-1 text-xs text-muted">
                                                        ID: {{ $certification->credential_id }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Issuer --}}
                                    <td class="px-6 py-5 text-sm text-ink">
                                        {{ $certification->issuer }}
                                    </td>

                                    {{-- Category --}}
                                    <td class="px-6 py-5">
                                        <span class="rounded-full bg-paper px-3 py-1 text-xs font-medium text-ink">
                                            {{ $certification->category }}
                                        </span>
                                    </td>

                                    {{-- Issue Date --}}
                                    <td class="px-6 py-5 text-sm text-muted">
                                        {{ $certification->issue_date?->format('M Y') ?? '—' }}
                                    </td>

                                    {{-- Visibility --}}
                                    <td class="px-6 py-5">
                                        @if ($certification->is_visible)
                                            <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                                Visible
                                            </span>
                                        @else
                                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                                Hidden
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Actions --}}
                                    <td class="px-6 py-5">
                                        <div class="flex items-center justify-end gap-3">
                                            <a
                                                href="{{ route('admin.certifications.edit', $certification) }}"
                                                class="text-sm font-semibold text-ink transition hover:text-coral"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                action="{{ route('admin.certifications.destroy', $certification) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this certification?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="text-sm font-semibold text-red-600 transition hover:text-red-800"
                                                >
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Back to Dashboard --}}
        <div class="mt-6">
            <a href="{{ route('admin.dashboard') }}"
               class="text-sm font-medium text-muted transition hover:text-coral">
                ← Back to Dashboard
            </a>
        </div>

    </div>
</section>
@endsection
