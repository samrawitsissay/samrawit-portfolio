
@extends('layouts.app')

@section('title', 'Manage Experience | Admin')

@section('content')
<section class="min-h-screen bg-paper px-6 py-12 lg:px-10">
    <div class="mx-auto max-w-7xl">

        <div class="mb-10 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
            <div>
                <p class="mb-2 font-mono text-xs uppercase tracking-widest text-coral">
                    Portfolio CMS
                </p>
                <h1 class="font-heading text-4xl font-bold text-ink">
                    Experience
                </h1>
                <p class="mt-2 text-muted">
                    Manage your internships and professional experience.
                </p>
            </div>

            <a href="{{ route('admin.experiences.create') }}"
               class="rounded-full bg-ink px-6 py-3 text-sm font-semibold text-white transition hover:bg-coral">
                + Add Experience
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-hidden rounded-2xl border border-line bg-white">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="border-b border-line bg-paper">
                        <tr>
                            <th class="px-6 py-4 text-xs uppercase tracking-wider text-muted">Organization</th>
                            <th class="px-6 py-4 text-xs uppercase tracking-wider text-muted">Position</th>
                            <th class="px-6 py-4 text-xs uppercase tracking-wider text-muted">Type</th>
                            <th class="px-6 py-4 text-xs uppercase tracking-wider text-muted">Period</th>
                            <th class="px-6 py-4 text-xs uppercase tracking-wider text-muted">Status</th>
                            <th class="px-6 py-4 text-xs uppercase tracking-wider text-muted">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-line">
                        @forelse($experiences as $experience)
                            <tr>
                                <td class="px-6 py-5 font-semibold text-ink">
                                    {{ $experience->company }}
                                </td>
                                <td class="px-6 py-5 text-sm text-muted">
                                    {{ $experience->position }}
                                </td>
                                <td class="px-6 py-5 text-sm text-muted">
                                    {{ $experience->type }}
                                </td>
                                <td class="px-6 py-5 text-sm text-muted">
                                    {{ $experience->period }}
                                </td>
                                <td class="px-6 py-5">
                                    @if($experience->is_visible)
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs text-green-700">Published</span>
                                    @else
                                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-600">Hidden</span>
                                    @endif
                                </td>
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('admin.experiences.edit', $experience) }}"
                                           class="text-sm font-semibold text-coral hover:underline">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.experiences.destroy', $experience) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this experience?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm font-semibold text-red-600 hover:underline">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-muted">
                                    No experience records yet. Click Add Experience to create your first one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <a href="{{ route('admin.dashboard') }}"
           class="mt-8 inline-block text-sm font-semibold text-muted hover:text-coral">
            ← Back to Dashboard
        </a>

    </div>
</section>
@endsection
