
@extends('layouts.app')

@section('title', 'Manage Projects | Admin')

@section('content')
<section class="min-h-screen bg-paper px-6 py-12 lg:px-10">
    <div class="mx-auto max-w-7xl">

        <div class="mb-10 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
            <div>
                <p class="mb-2 font-mono text-xs uppercase tracking-widest text-coral">
                    Portfolio CMS
                </p>
                <h1 class="font-heading text-4xl font-bold text-ink">
                    Projects
                </h1>
                <p class="mt-2 text-muted">
                    Manage your portfolio projects and case studies.
                </p>
            </div>

            <a href="{{ route('admin.projects.create') }}"
               class="rounded-full bg-ink px-6 py-3 text-sm font-semibold text-white transition hover:bg-coral">
                + Add Project
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-5 flex flex-wrap gap-4 text-sm text-muted">
            <span>Total projects: <strong class="text-ink">{{ $projects->total() }}</strong></span>
            <span>Published: <strong class="text-ink">{{ \App\Models\Project::where('is_visible', true)->count() }}</strong></span>
            <span>Hidden: <strong class="text-ink">{{ \App\Models\Project::where('is_visible', false)->count() }}</strong></span>
        </div>

        <div class="overflow-hidden rounded-2xl border border-line bg-white">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="border-b border-line bg-paper">
                        <tr>
                            <th class="px-6 py-4 text-xs uppercase tracking-wider text-muted">Project</th>
                            <th class="px-6 py-4 text-xs uppercase tracking-wider text-muted">Category</th>
                            <th class="px-6 py-4 text-xs uppercase tracking-wider text-muted">Technologies</th>
                            <th class="px-6 py-4 text-xs uppercase tracking-wider text-muted">Order</th>
                            <th class="px-6 py-4 text-xs uppercase tracking-wider text-muted">Status</th>
                            <th class="px-6 py-4 text-xs uppercase tracking-wider text-muted">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-line">
                        @forelse($projects as $project)
                            <tr>
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-3">
                                        @if($project->image_path)
                                            <div class="h-12 w-14 shrink-0 overflow-hidden rounded-lg bg-paper">
                                                <img
                                                    src="{{ str_starts_with($project->image_path, 'images/')
                                                        ? asset($project->image_path)
                                                        : \Illuminate\Support\Facades\Storage::url($project->image_path) }}"
                                                    alt="{{ $project->name }}"
                                                    class="h-full w-full object-cover"
                                                >
                                            </div>
                                        @endif

                                        <div>
                                            <p class="font-semibold text-ink">{{ $project->name }}</p>
                                            <p class="mt-1 text-xs text-muted">{{ $project->project_type }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-5 text-sm text-muted">
                                    {{ $project->category }}
                                </td>

                                <td class="px-6 py-5 text-sm text-muted">
                                    {{ implode(', ', $project->technologies ?? []) }}
                                </td>

                                <td class="px-6 py-5 text-sm text-muted">
                                    {{ $project->sort_order }}
                                </td>

                                <td class="px-6 py-5">
                                    @if($project->is_visible)
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs text-green-700">
                                            Published
                                        </span>
                                    @else
                                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-gray-600">
                                            Hidden
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('admin.projects.edit', $project) }}"
                                           class="text-sm font-semibold text-coral hover:underline">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.projects.destroy', $project) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this project?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-sm font-semibold text-red-600 hover:underline">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-muted">
                                    No projects yet. Click Add Project to create your first one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $projects->links() }}
        </div>

        <a href="{{ route('admin.dashboard') }}"
           class="mt-8 inline-block text-sm font-semibold text-muted hover:text-coral">
            &larr; Back to Dashboard
        </a>

    </div>
</section>
@endsection
