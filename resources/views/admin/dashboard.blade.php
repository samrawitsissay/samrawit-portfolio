
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#171717">
    <title>Admin Dashboard | Samrawit Sissay</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body class="min-h-screen bg-paper text-ink">

<header class="bg-ink text-white">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">
        <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold">
            Samrawit <span class="text-coral">/ Admin</span>
        </a>

        <div class="flex items-center gap-5">
            <span class="hidden text-sm text-gray-300 sm:block">
                {{ auth()->user()->name }}
            </span>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-sm text-coral transition hover:text-white">
                    <i class="fa-solid fa-right-from-bracket mr-2"></i>
                    Logout
                </button>
            </form>
        </div>
    </div>
</header>

<main class="mx-auto max-w-7xl px-6 py-12">

    {{-- Welcome --}}
    <div class="mb-10">
        <p class="mb-3 font-mono text-xs uppercase tracking-[0.2em] text-coral">
            Portfolio Management
        </p>

        <h1 class="font-heading text-4xl font-bold">
            Welcome, {{ auth()->user()->name }}
        </h1>

        <p class="mt-3 text-muted">
            Manage your portfolio content and messages from here.
        </p>
    </div>

    {{-- Statistics --}}
    <div class="mb-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">

        {{-- Projects --}}
        <div class="rounded-xl border border-line bg-white p-6">
            <div class="mb-4 flex items-center justify-between">
                <span class="text-sm text-muted">Projects</span>
                <i class="fa-solid fa-code text-xl text-coral"></i>
            </div>
            <p class="text-3xl font-bold">{{ $stats['projects'] ?? 0 }}</p>
            <p class="mt-2 text-xs text-muted">Portfolio projects</p>
        </div>

        {{-- Experiences --}}
        <div class="rounded-xl border border-line bg-white p-6">
            <div class="mb-4 flex items-center justify-between">
                <span class="text-sm text-muted">Experiences</span>
                <i class="fa-solid fa-briefcase text-xl text-coral"></i>
            </div>
            <p class="text-3xl font-bold">{{ $stats['experiences'] ?? 0 }}</p>
            <p class="mt-2 text-xs text-muted">Total records</p>
        </div>

        {{-- Certifications --}}
        <div class="rounded-xl border border-line bg-white p-6">
            <div class="mb-4 flex items-center justify-between">
                <span class="text-sm text-muted">Certifications</span>
                <i class="fa-solid fa-award text-xl text-coral"></i>
            </div>
            <p class="text-3xl font-bold">{{ $stats['certifications'] ?? 0 }}</p>
            <p class="mt-2 text-xs text-muted">Total credentials</p>
        </div>

        {{-- Messages --}}
        <div class="rounded-xl border border-line bg-white p-6">
            <div class="mb-4 flex items-center justify-between">
                <span class="text-sm text-muted">Messages</span>
                <i class="fa-solid fa-envelope text-xl text-coral"></i>
            </div>
            <p class="text-3xl font-bold">{{ $stats['messages'] ?? 0 }}</p>
            <p class="mt-2 text-xs text-muted">Contact form submissions</p>
        </div>

        {{-- Unread messages --}}
        <div class="rounded-xl border border-line bg-white p-6">
            <div class="mb-4 flex items-center justify-between">
                <span class="text-sm text-muted">Unread messages</span>
                <i class="fa-solid fa-envelope-open-text text-xl text-coral"></i>
            </div>
            <p class="text-3xl font-bold">{{ $stats['unread'] ?? 0 }}</p>
            <p class="mt-2 text-xs text-muted">Need your attention</p>
        </div>

    </div>

    {{-- Management sections --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Manage your portfolio</h2>
        <p class="mt-2 text-sm text-muted">
            Choose a section to manage its content.
        </p>
    </div>

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-2 xl:grid-cols-4">

        {{-- Projects --}}
        <a href="{{ route('admin.projects.index') }}"
           class="group rounded-xl border border-line bg-white p-6 transition hover:-translate-y-1 hover:border-coral hover:shadow-lg">

            <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-lg bg-coral/10 text-xl text-coral">
                <i class="fa-solid fa-code"></i>
            </div>

            <h3 class="text-xl font-bold">Projects</h3>

            <p class="mt-2 text-sm text-muted">
                Add, edit, organize and publish your portfolio projects.
            </p>

            <span class="mt-5 inline-block text-sm font-semibold text-coral">
                Manage projects
                <i class="fa-solid fa-arrow-right ml-1"></i>
            </span>
        </a>

        {{-- Experience --}}
        <a href="{{ route('admin.experiences.index') }}"
           class="group rounded-xl border border-line bg-white p-6 transition hover:-translate-y-1 hover:border-coral hover:shadow-lg">

            <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-lg bg-coral/10 text-xl text-coral">
                <i class="fa-solid fa-briefcase"></i>
            </div>

            <h3 class="text-xl font-bold">Experience</h3>

            <p class="mt-2 text-sm text-muted">
                Manage internships and professional experience.
            </p>

            <span class="mt-5 inline-block text-sm font-semibold text-coral">
                Manage experience
                <i class="fa-solid fa-arrow-right ml-1"></i>
            </span>
        </a>

        {{-- Certifications --}}
        <a href="{{ route('admin.certifications.index') }}"
           class="group rounded-xl border border-line bg-white p-6 transition hover:-translate-y-1 hover:border-coral hover:shadow-lg">

            <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-lg bg-coral/10 text-xl text-coral">
                <i class="fa-solid fa-award"></i>
            </div>

            <h3 class="text-xl font-bold">Certifications</h3>

            <p class="mt-2 text-sm text-muted">
                Add and update courses and credentials.
            </p>

            <span class="mt-5 inline-block text-sm font-semibold text-coral">
                Manage certifications
                <i class="fa-solid fa-arrow-right ml-1"></i>
            </span>
        </a>

        {{-- Messages --}}
        <a href="{{ route('admin.messages.index') }}"
           class="group rounded-xl border border-line bg-white p-6 transition hover:-translate-y-1 hover:border-coral hover:shadow-lg">

            <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-lg bg-coral/10 text-xl text-coral">
                <i class="fa-solid fa-envelope"></i>
            </div>

            <h3 class="text-xl font-bold">Messages</h3>

            <p class="mt-2 text-sm text-muted">
                Read and manage messages from portfolio visitors.
            </p>

            <span class="mt-5 inline-block text-sm font-semibold text-coral">
                Open inbox ({{ $stats['unread'] ?? 0 }} unread)
                <i class="fa-solid fa-arrow-right ml-1"></i>
            </span>
        </a>

    </div>

    {{-- Public portfolio link --}}
    <div class="mt-10 border-t border-line pt-7">
        <a href="{{ route('home') }}" target="_blank"
           class="inline-flex items-center gap-2 text-sm font-semibold transition hover:text-coral">

            <i class="fa-solid fa-arrow-up-right-from-square"></i>
            View public portfolio
        </a>
    </div>

</main>
</body>
</html>
