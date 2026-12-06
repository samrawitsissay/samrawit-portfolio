
@extends('layouts.app')

@section('title', 'Samrawit Sissay | Full-Stack Developer & AI Enthusiast')
@section('description', 'Explore the projects, experience and technical work of Samrawit Sissay.')

@section('content')

@php
   

    $categories = [
        'All Projects',
        'Mobile Apps',
        'Web Applications',
        'AI & Machine Learning',
        'IoT & Embedded Systems',
        'Backend & APIs',
        'Experiments',
    ];

    $expertise = [
        [
            'number' => '01',
            'title' => 'Web Development',
            'description' => 'Building web applications, interfaces and backend-powered digital products.',
            'skills' => 'Laravel · Vue 3 · JavaScript · Spring Boot · Django',
        ],
        [
            'number' => '02',
            'title' => 'Mobile Development',
            'description' => 'Creating mobile experiences and connecting applications to APIs and services.',
            'skills' => 'Flutter · Dart · Firebase · REST APIs',
        ],
        [
            'number' => '03',
            'title' => 'AI & Intelligent Systems',
            'description' => 'Exploring machine learning, computer vision and practical intelligent applications.',
            'skills' => 'Python · OpenCV · YOLOv8 · Machine Learning',
        ],
        [
            'number' => '04',
            'title' => 'IoT & Embedded Systems',
            'description' => 'Working with microcontrollers, sensors and connected hardware prototypes.',
            'skills' => 'ESP32 · ESP8266 · Arduino · Sensors',
        ],
        [
            'number' => '05',
            'title' => 'Backend & Databases',
            'description' => 'Developing application logic, APIs, data models and system integrations.',
            'skills' => 'PHP · Laravel · Spring Boot · MySQL · PostgreSQL',
        ],
        [
            'number' => '06',
            'title' => 'Collaboration',
            'description' => 'Working with teams, sharing ideas and explaining technical concepts.',
            'skills' => 'Git · Agile teamwork · Technical teaching',
        ],
    ];
@endphp


{{-- HERO --}}
<section class="relative isolate overflow-hidden bg-ink px-6 pb-20 pt-32 text-white lg:px-10 lg:pb-28 lg:pt-40">

    {{-- Background decoration --}}
    <div class="pointer-events-none absolute -right-32 top-20 h-96 w-96 rounded-full bg-coral/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -left-40 bottom-0 h-80 w-80 rounded-full bg-coral/5 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-6xl items-center gap-14 lg:grid-cols-2">

        {{-- Introduction --}}
        <div class="order-2 max-w-2xl lg:order-1">

            <div class="mb-7 flex items-center gap-3">
                <span class="h-px w-10 bg-coral"></span>
                <span class="font-mono text-xs uppercase tracking-[0.25em] text-coral">
                    Full-Stack Developer · AI Enthusiast
                </span>
            </div>

            <h1 class="font-display text-5xl font-semibold leading-[1.08] tracking-tight sm:text-6xl lg:text-7xl">
                Hello, I'm
                <span class="block text-coral">Samrawit Sissay.</span>

            </h1>

            <p class="mt-8 max-w-xl text-base leading-8 text-white/65 sm:text-lg">
                I develop web and mobile
    applications, build backend systems, and explore AI-driven solutions
    to address practical challenges.
                I enjoy turning ideas into practical, meaningful technology.
            </p>

            {{-- Action buttons --}}
            <div class="mt-10 flex flex-wrap gap-4">

                <a
                    href="{{ route('home') }}#work"
                    class="inline-flex items-center gap-3 rounded-full bg-coral px-7 py-4 text-sm font-bold text-ink shadow-lg shadow-coral/10 transition duration-300 hover:-translate-y-1 hover:bg-white"
                >
                    Explore My Work
                    <span>↗</span>
                </a>

                <a
                    href="{{ route('home') }}#contact"
                    class="inline-flex items-center gap-3 rounded-full border border-white/20 px-7 py-4 text-sm font-semibold text-white transition duration-300 hover:-translate-y-1 hover:border-coral hover:text-coral"
                >
                    Contact Me
                    <span>↗</span>
                </a>

            </div>

            {{-- Professional details --}}
            <div class="mt-14 flex flex-wrap items-center gap-x-8 gap-y-4 border-t border-white/10 pt-7">

                <div>
                    <p class="font-mono text-[10px] uppercase tracking-[0.2em] text-white/40">
                        Based in
                    </p>
                    <p class="mt-2 text-sm text-white/80">
                        Addis Ababa, Ethiopia
                    </p>
                </div>

                <div class="h-8 w-px bg-white/15"></div>

                <div>
                    <p class="font-mono text-[10px] uppercase tracking-[0.2em] text-white/40">
                        Availability
                    </p>
                    <p class="mt-2 flex items-center gap-2 text-sm text-white/80">
                        <span class="h-2 w-2 rounded-full bg-green-400"></span>
                        Open to opportunities
                    </p>
                </div>

            </div>
        </div>

        {{-- Portrait --}}
        <div class="relative order-1 mx-auto flex w-full max-w-lg items-end justify-center lg:order-2 lg:justify-end">

            <div class="absolute bottom-0 right-4 h-[78%] w-[78%] rounded-t-full bg-coral/15 sm:right-8"></div>

            <div class="absolute right-0 top-12 h-24 w-24 rounded-full border border-coral/40 sm:right-5"></div>

            <div class="absolute bottom-12 left-2 h-16 w-16 rounded-full border border-white/10"></div>

            <img
                src="{{ asset('images/portrait.png') }}"
                alt="Portrait of Samrawit Sissay"
                class="relative z-10 max-h-[570px] w-auto max-w-full object-contain object-bottom drop-shadow-2xl"
            >

        </div>

    </div>
</section>


{{-- ABOUT --}}
<section id="about" class="relative overflow-hidden bg-ink px-6 py-24 text-paper lg:px-10 lg:py-32">

    <div class="pointer-events-none absolute -right-32 top-20 h-80 w-80 rounded-full bg-coral/5 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-6xl gap-12 lg:grid-cols-[0.8fr_1.2fr] lg:gap-20">

        {{-- Section heading --}}
        <div>
            <p class="font-mono text-xs uppercase tracking-[0.25em] text-coral">
                01 / About Me
            </p>

            <h2 class="mt-6 font-display text-4xl font-semibold leading-tight tracking-tight sm:text-5xl">
                A foundation in engineering.
                <span class="text-coral">A mindset for innovation.</span>
            </h2>

            <div class="mt-8 h-px w-16 bg-coral"></div>
        </div>

        {{-- About content --}}
        <div>
            <p class="text-xl leading-9 text-paper sm:text-2xl">
                I am a developer driven by curiosity, problem-solving, and the
                opportunity to create technology that makes a meaningful difference.
            </p>

            <p class="mt-7 leading-8 text-muted">
                With a background in Electrical and Computer Engineering from
                Addis Ababa Science and Technology University and Marketing
                Management from St. Mary's University, I bring together technical
                knowledge and an understanding of people, products, and business needs.
            </p>

  

            <p class="mt-5 leading-8 text-muted">
                I value continuous learning, thoughtful engineering, and building
                solutions that are useful, accessible, and reliable.
            </p>

        </div>
    </div>
</section>


{{-- PROJECTS --}}
<section id="work" class="bg-ink px-6 py-24 text-paper lg:px-10 lg:py-32" x-data="{ activeCategory: 'All Projects' }">
    <div class="mx-auto max-w-5xl">

        <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
            <div>
                <p class="font-mono text-xs uppercase tracking-[0.25em] text-muted">02 / Selected work</p>
                <h2 class="mt-5 font-display text-4xl font-semibold tracking-tight sm:text-6xl">
                    Projects & experiments<span class="text-coral">.</span>
                </h2>
            </div>

            <p class="max-w-sm leading-7 text-muted">
                A collection of applications, intelligent systems and technical
                projects I've worked on.
            </p>
        </div>

        {{-- Category filters --}}
        <div class="mt-12 flex flex-wrap gap-3">
            @foreach ($categories as $category)
                <button
                    type="button"
                    @click="activeCategory = @js($category)"
                    :class="activeCategory === @js($category)
    ? 'bg-coral text-ink border-coral'
    : 'border-white/20 text-white/70 hover:border-coral hover:text-coral'"
                    class="rounded-full border px-5 py-2.5 text-sm transition"
                >
                    {{ $category }}
                </button>
            @endforeach
        </div>

       
{{-- Project cards --}}
<div class="mt-12 grid gap-7 md:grid-cols-2 lg:grid-cols-3">
    
@forelse ($projects as $project)
    <article
        x-show="activeCategory === 'All Projects' || activeCategory === @js($project->category)"
        x-transition
        class="group overflow-hidden rounded-2xl bg-paper text-ink shadow-lg shadow-black/10 transition duration-300 hover:-translate-y-2 hover:shadow-xl"
    >
        {{-- Project image --}}
        <div class="relative h-56 overflow-hidden {{ $project->theme ?? 'bg-coral/10' }}">

            @if ($project->image_path &&
                (str_starts_with($project->image_path, 'images/')
                    ? file_exists(public_path($project->image_path))
                    : \Illuminate\Support\Facades\Storage::disk('public')->exists($project->image_path)))

                <img
                    src="{{ str_starts_with($project->image_path, 'images/')
                        ? asset($project->image_path)
                        : \Illuminate\Support\Facades\Storage::url($project->image_path) }}"
                    alt="{{ $project->name }} project cover"
                    class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
                    loading="lazy"
                >

            @else
                <div class="flex h-full items-center justify-center">
                    <div class="absolute -right-12 -top-12 h-40 w-40 rounded-full border border-ink/10 transition duration-500 group-hover:scale-125"></div>
                    <div class="absolute -bottom-16 -left-10 h-48 w-48 rounded-full border border-ink/10"></div>

                    <div class="relative flex h-28 w-28 items-center justify-center rounded-2xl border border-ink/15 bg-white/40 font-display text-4xl font-bold text-ink/70 shadow-sm transition duration-500 group-hover:rotate-3 group-hover:scale-105">
                        {{ $project->symbol ?? 'P' }}
                    </div>
                </div>
            @endif

            <div class="absolute inset-0 bg-gradient-to-t from-ink/65 via-transparent to-transparent"></div>

            <span class="absolute bottom-5 left-6 font-mono text-[10px] uppercase tracking-[0.2em] text-white">
                {{ $project->project_type }}
            </span>

            <span class="absolute right-6 top-5 font-mono text-xs text-white">
                {{ str_pad($project->sort_order, 2, '0', STR_PAD_LEFT) }}
            </span>
        </div>

        {{-- Project details --}}
        <div class="p-7">
            <p class="font-mono text-[10px] uppercase tracking-[0.15em] text-coral">
                {{ $project->category }}
            </p>

            <h3 class="mt-3 font-display text-2xl font-semibold leading-tight text-ink">
                {{ $project->name }}
            </h3>

            <p class="mt-4 min-h-24 text-sm leading-7 text-muted">
                {{ $project->description }}
            </p>

            {{-- Technologies --}}
            <div class="mt-6 flex flex-wrap gap-2">
                @foreach ($project->technologies ?? [] as $skill)
                    <span class="rounded-full border border-line px-3 py-1.5 text-[11px] text-muted">
                        {{ $skill }}
                    </span>
                @endforeach
            </div>


{{-- Project links: GitHub and Live Demo --}}
@if ($project->github_url || $project->live_url)
    <div class="mt-6 flex items-center justify-end gap-3">

        @if ($project->github_url)
            <a
                href="{{ $project->github_url }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex h-10 items-center gap-2 rounded-full border border-line px-4 text-ink transition hover:border-coral hover:bg-coral hover:text-white"
                aria-label="Open {{ $project->name }} GitHub repository"
                title="GitHub repository"
            >
                <i class="fa-brands fa-github text-lg" aria-hidden="true"></i>
                <span class="text-xs font-semibold">GitHub</span>
            </a>
        @endif

        @if ($project->live_url)
            <a
                href="{{ $project->live_url }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex h-10 items-center gap-2 rounded-full bg-coral px-4 text-white transition hover:opacity-80"
                aria-label="View {{ $project->name }} live demo"
                title="Live demo"
            >
                <span class="text-xs font-semibold">Live Demo</span>
                <i class="fa-solid fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i>
            </a>
        @endif

    </div>
@endif

        </div>
    </article>
@empty
    <p class="col-span-full py-12 text-center text-muted">
        Projects will be added soon.
    </p>
@endforelse

</div>


        <p class="mt-10 text-center font-mono text-xs uppercase tracking-wider text-muted">
            More projects and case studies coming soon
        </p>
    </div>
</section>


{{-- EXPERTISE --}}
<section id="expertise" class="relative overflow-hidden bg-ink px-6 py-24 text-paper lg:px-10 lg:py-32">

    <div class="mx-auto max-w-6xl">

        {{-- Section heading --}}
        <div class="max-w-2xl">
            <p class="font-mono text-xs uppercase tracking-[0.25em] text-coral">
                03 / Technical Expertise
            </p>

            <h2 class="mt-5 font-display text-4xl font-semibold tracking-tight sm:text-5xl">
                Technologies & capabilities<span class="text-coral">.</span>
            </h2>

            <p class="mt-6 max-w-xl leading-8 text-muted">
                The technologies, tools, and technical disciplines I work with
                to design, develop, and deliver practical software solutions.
            </p>
        </div>

        {{-- Expertise cards --}}
        <div class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

            @foreach ($expertise as $item)
                <article class="group relative overflow-hidden rounded-2xl border border-white/10 bg-white/[0.03] p-7 transition duration-300 hover:-translate-y-1 hover:border-coral/50 hover:bg-white/[0.06]">

                    {{-- Decorative accent --}}
                    <div class="absolute right-0 top-0 h-20 w-20 rounded-bl-full bg-coral/[0.04] transition group-hover:bg-coral/10"></div>

                    <div class="relative">

                        <div class="flex items-center justify-between">
                            <span class="font-mono text-xs tracking-widest text-coral">
                                {{ $item['number'] }}
                            </span>

                            <span class="h-2 w-2 rounded-full bg-coral/60 transition group-hover:bg-coral"></span>
                        </div>

                        <h3 class="mt-8 font-display text-2xl font-semibold tracking-tight text-paper">
                            {{ $item['title'] }}
                        </h3>

                        <p class="mt-4 text-sm leading-7 text-muted">
                            {{ $item['description'] }}
                        </p>

                        <div class="mt-7 border-t border-white/10 pt-5">
                            <p class="font-mono text-xs leading-7 text-white/65">
                                {{ $item['skills'] }}
                            </p>
                        </div>

                    </div>
                </article>
            @endforeach

        </div>
    </div>
</section>



{{-- EXPERIENCE --}}
<section id="experience" class="bg-ink px-6 py-24 text-white lg:px-10 lg:py-32">

    <div class="mx-auto grid max-w-6xl gap-14 lg:grid-cols-[0.85fr_1.15fr] lg:gap-16">

        {{-- Left heading --}}
        <div>
            <p class="font-mono text-xs uppercase tracking-[0.25em] text-coral">
                04 / Career Journey
            </p>

            <h2 class="mt-5 font-display text-5xl font-semibold tracking-tight sm:text-6xl lg:text-7xl">
                Experience<span class="text-coral">.</span>
            </h2>

            <p class="mt-7 max-w-sm text-sm leading-8 text-white/50">
                My professional journey through software development,
                technical education, and engineering.
            </p>
        </div>

        {{-- Right timeline --}}
        <div class="relative">

            @forelse ($experiences as $experience)

                <article class="grid grid-cols-[24px_minmax(0,1fr)] gap-x-4 gap-y-4 border-b border-white/10 py-8 first:pt-0 sm:grid-cols-[minmax(0,0.9fr)_28px_minmax(0,1.2fr)] sm:gap-x-5">

                    {{-- Company and period --}}
                    <div class="col-start-2 row-start-1 sm:col-start-1">

                        <h3 class="font-display text-xl font-semibold text-white sm:text-2xl">
                            {{ $experience->company }}
                        </h3>

                        <p class="mt-2 font-mono text-xs leading-6 text-white/50">
                            {{ $experience->period }}
                        </p>

                        <span class="mt-2 inline-block text-[10px] uppercase tracking-widest text-coral">
                            {{ $experience->type }}
                        </span>

                    </div>

                    {{-- Timeline marker and connecting line --}}
                    <div class="relative col-start-1 row-span-2 row-start-1 flex justify-center sm:col-start-2 sm:row-span-1">

                        <span class="absolute inset-y-[-2rem] w-px bg-white/20"></span>

                        <span class="relative z-10 mt-1.5 h-3.5 w-3.5 rounded-full border-2 border-coral bg-ink shadow-[0_0_12px_rgba(233,138,105,0.25)]"></span>

                    </div>

                    {{-- Position and description --}}
                    <div class="col-start-2 row-start-2 sm:col-start-3 sm:row-start-1">

                        <h4 class="font-display text-xl font-semibold leading-snug text-white sm:text-2xl">
                            {{ $experience->position }}
                        </h4>

                        <p class="mt-3 text-sm leading-7 text-white/60">
                            {{ $experience->description }}
                        </p>

                    </div>

                </article>

            @empty

                <div class="border-t border-white/15 py-8">
                    <p class="text-sm text-white/50">
                        No published experience records are available yet.
                    </p>
                </div>

            @endforelse

        </div>
    </div>
</section>



{{-- EDUCATION --}}
<section id="education" class="bg-ink px-6 py-24 text-paper lg:px-10 lg:py-32">
    <div class="mx-auto grid max-w-5xl gap-12 md:grid-cols-[0.8fr_1.2fr]">

        <div>
            <p class="font-mono text-xs uppercase tracking-[0.25em] text-coral">
                05 / Education
            </p>

            <h2 class="mt-5 font-display text-4xl font-semibold tracking-tight sm:text-5xl">
                Education<span class="text-coral">.</span>
            </h2>

            <p class="mt-6 max-w-sm text-sm leading-7 text-white/55">
                My academic background combines engineering and business,
                giving me both technical and creative perspectives.
            </p>
        </div>

        <div class="space-y-10">

            {{-- Electrical and Computer Engineering --}}
            <article class="border-t border-white/15 pt-7 transition duration-300 hover:border-coral">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="font-mono text-xs text-coral">
                        2021 — 2026
                    </span>

                    <span class="rounded-full border border-white/15 px-3 py-1 font-mono text-[10px] uppercase tracking-wider text-white/55">
                        Engineering
                    </span>
                </div>

                <h3 class="mt-5 font-display text-2xl font-semibold leading-tight text-paper">
                    B.Sc. Electrical & Computer Engineering
                </h3>

                <p class="mt-3 text-sm leading-7 text-white/55">
                    Addis Ababa Science and Technology University
                </p>
            </article>

            {{-- Marketing Management --}}
            <article class="border-t border-white/15 pt-7 transition duration-300 hover:border-coral">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="font-mono text-xs text-coral">
                        2022 — 2026
                    </span>

                    <span class="rounded-full border border-white/15 px-3 py-1 font-mono text-[10px] uppercase tracking-wider text-white/55">
                        Business
                    </span>
                </div>

                <h3 class="mt-5 font-display text-2xl font-semibold leading-tight text-paper">
                    B.A. Marketing Management
                </h3>

                <p class="mt-3 text-sm leading-7 text-white/55">
                    St. Mary's University, Ethiopia
                </p>
            </article>

        </div>
    </div>
</section>



{{-- CERTIFICATIONS & COURSES --}}
<section id="certifications" class="bg-ink px-6 py-24 text-paper lg:px-10 lg:py-32">
    <div class="mx-auto max-w-5xl">

        {{-- Section heading --}}
        <div class="mb-12 flex flex-col justify-between gap-8 md:flex-row md:items-end">
            <div>
                <p class="font-mono text-xs uppercase tracking-[0.25em] text-coral">
                    06 / Learning & Development
                </p>

                <h2 class="mt-5 font-display text-4xl font-semibold tracking-tight sm:text-5xl">
                    Certifications & Courses<span class="text-coral">.</span>
                </h2>
            </div>

            <div class="flex items-end justify-between gap-6">
                <p class="max-w-md text-sm leading-7 text-white/55">
                    A collection of certifications, courses and training programs
                    that reflect my continuous learning and professional growth.
                </p>

                {{-- Desktop navigation --}}
                <div class="hidden shrink-0 gap-3 sm:flex">
                    <button
                        type="button"
                        onclick="scrollCertifications(-1)"
                        aria-label="Previous certifications"
                        class="flex h-12 w-12 items-center justify-center rounded-full border border-white/20 text-paper transition duration-300 hover:-translate-y-1 hover:border-coral hover:bg-coral hover:text-ink"
                    >
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>

                    <button
                        type="button"
                        onclick="scrollCertifications(1)"
                        aria-label="Next certifications"
                        class="flex h-12 w-12 items-center justify-center rounded-full border border-white/20 text-paper transition duration-300 hover:-translate-y-1 hover:border-coral hover:bg-coral hover:text-ink"
                    >
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Certifications carousel --}}
        <div
            id="certifications-slider"
            class="flex snap-x snap-mandatory gap-6 overflow-x-auto scroll-smooth pb-8"
            style="scrollbar-width: none;"
        >

            @forelse ($certifications as $certification)

                <article class="group min-w-[85%] snap-start overflow-hidden rounded-2xl border border-white/10 bg-paper text-ink transition duration-500 hover:-translate-y-2 hover:border-coral hover:shadow-xl sm:min-w-[48%] lg:min-w-[calc(33.333%-1rem)]">

                    {{-- Certificate image --}}
                    <div class="flex h-56 items-center justify-center overflow-hidden bg-white p-5">
                        @if ($certification->image)
                            <img
                                src="{{ asset('storage/' . $certification->image) }}"
                                alt="{{ $certification->title }} certificate"
                                class="h-full w-full object-contain transition duration-500 group-hover:scale-105"
                                loading="lazy"
                            >
                        @else
                            <div class="flex h-24 w-24 items-center justify-center rounded-2xl bg-coral/10 text-4xl text-coral">
                                <i class="fa-solid fa-award"></i>
                            </div>
                        @endif
                    </div>

                    {{-- Certificate details --}}
                    <div class="p-7">

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <span class="rounded-full bg-coral/10 px-3 py-1.5 font-mono text-[10px] font-semibold uppercase tracking-wider text-coral">
                                {{ $certification->category }}
                            </span>

                            @if ($certification->issue_date)
                                <span class="font-mono text-xs text-muted">
                                    {{ $certification->issue_date->format('M Y') }}
                                </span>
                            @endif
                        </div>

                        <h3 class="mt-5 font-display text-xl font-semibold leading-tight text-ink">
                            {{ $certification->title }}
                        </h3>

                        <p class="mt-2 text-sm font-semibold text-coral">
                            {{ $certification->issuer }}
                        </p>

                        @if ($certification->description)
                            <p class="mt-4 text-sm leading-7 text-muted">
                                {{ $certification->description }}
                            </p>
                        @endif

                        @if ($certification->credential_url)
                            <div class="mt-6 border-t border-line pt-5">
                                <a
                                    href="{{ $certification->credential_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-2 text-sm font-semibold text-ink transition hover:text-coral"
                                >
                                    View Credential
                                    <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                                </a>
                            </div>
                        @endif

                    </div>
                </article>

            @empty

                <div class="w-full rounded-2xl border border-white/10 bg-paper p-12 text-center text-ink">
                    <i class="fa-solid fa-award text-3xl text-coral"></i>

                    <h3 class="mt-5 font-display text-xl font-semibold">
                        Learning in progress
                    </h3>

                    <p class="mt-2 text-sm text-muted">
                        Certifications and courses will be added here soon.
                    </p>
                </div>

            @endforelse

        </div>

        {{-- Mobile navigation --}}
        <div class="mt-4 flex justify-center gap-3 sm:hidden">
            <button
                type="button"
                onclick="scrollCertifications(-1)"
                aria-label="Previous certifications"
                class="flex h-12 w-12 items-center justify-center rounded-full border border-white/20 text-paper transition hover:border-coral hover:bg-coral hover:text-ink"
            >
                <i class="fa-solid fa-arrow-left"></i>
            </button>

            <button
                type="button"
                onclick="scrollCertifications(1)"
                aria-label="Next certifications"
                class="flex h-12 w-12 items-center justify-center rounded-full border border-white/20 text-paper transition hover:border-coral hover:bg-coral hover:text-ink"
            >
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>

    </div>
</section>

{{-- Certification carousel functionality --}}
<script>
    function scrollCertifications(direction) {
        const slider = document.getElementById('certifications-slider');

        if (!slider) return;

        slider.scrollBy({
            left: direction * slider.clientWidth * 0.85,
            behavior: 'smooth'
        });
    }
</script>


{{-- CONTACT --}}
<section id="contact" class="bg-ink px-6 py-24 text-paper lg:px-10 lg:py-32">
    <div class="mx-auto grid max-w-6xl gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:items-center lg:gap-20">

        {{-- Left: Contact introduction --}}
        <div>
            <p class="font-mono text-xs uppercase tracking-[0.25em] text-coral">
                Have a project in mind?
            </p>

            <h2 class="mt-5 font-display text-4xl font-semibold leading-tight tracking-tight text-paper sm:text-5xl">
                Let's build something
                <span class="text-coral italic">meaningful</span>
                together.
            </h2>

            <p class="mt-6 max-w-md leading-8 text-white/60">
                Have an idea, a project, or an opportunity to discuss?
                I'd love to hear from you. Send me a message and let's connect.
            </p>

            {{-- Social and contact icons only --}}
            <div class="mt-10 flex items-center gap-4">

                {{-- Email --}}
                <a
                    href="mailto:samrawitsissayg.michael@gmail.com"
                    aria-label="Send me an email"
                    title="Email"
                    class="flex h-12 w-12 items-center justify-center rounded-full border border-white/20 text-paper transition duration-300 hover:-translate-y-1 hover:border-coral hover:bg-coral hover:text-ink"
                >
                    <i class="fa-regular fa-envelope text-lg" aria-hidden="true"></i>
                </a>

                {{-- GitHub --}}
                <a
                    href="https://github.com/samrawitsissay"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="Visit my GitHub profile"
                    title="GitHub"
                    class="flex h-12 w-12 items-center justify-center rounded-full border border-white/20 text-paper transition duration-300 hover:-translate-y-1 hover:border-coral hover:bg-coral hover:text-ink"
                >
                    <i class="fa-brands fa-github text-lg" aria-hidden="true"></i>
                </a>

                {{-- LinkedIn --}}
                <a
                    href="https://www.linkedin.com/in/samrawit-sissay-646556294"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="Visit my LinkedIn profile"
                    title="LinkedIn"
                    class="flex h-12 w-12 items-center justify-center rounded-full border border-white/20 text-paper transition duration-300 hover:-translate-y-1 hover:border-coral hover:bg-coral hover:text-ink"
                >
                    <i class="fa-brands fa-linkedin-in text-lg" aria-hidden="true"></i>
                </a>

            </div>
        </div>

        {{-- Right: Contact form --}}
        <div class="rounded-2xl border border-white/10 bg-paper p-6 text-ink shadow-2xl shadow-black/20 sm:p-8">

            <div class="mb-7">
                <p class="font-mono text-[10px] uppercase tracking-[0.2em] text-coral">
                    Get in touch
                </p>

                <h3 class="mt-2 font-display text-2xl font-semibold text-ink">
                    Send me a message
                </h3>

                <p class="mt-2 text-sm leading-6 text-muted">
                    Fill out the form below and I'll get back to you.
                </p>
            </div>

            <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                @csrf

                {{-- Name and Email --}}
                <div class="grid gap-5 sm:grid-cols-2">

                    <div>
                        <label for="name" class="mb-2 block text-xs font-semibold text-ink">
                            Your Name
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            placeholder="Enter your name"
                            class="w-full rounded-lg border border-line bg-white px-4 py-3 text-sm text-ink outline-none transition placeholder:text-muted/70 focus:border-coral focus:ring-2 focus:ring-coral/10"
                        >

                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-xs font-semibold text-ink">
                            Your Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            placeholder="you@example.com"
                            class="w-full rounded-lg border border-line bg-white px-4 py-3 text-sm text-ink outline-none transition placeholder:text-muted/70 focus:border-coral focus:ring-2 focus:ring-coral/10"
                        >

                        @error('email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- Subject --}}
                <div>
                    <label for="subject" class="mb-2 block text-xs font-semibold text-ink">
                        Subject
                    </label>

                    <input
                        type="text"
                        id="subject"
                        name="subject"
                        value="{{ old('subject') }}"
                        required
                        placeholder="What would you like to discuss?"
                        class="w-full rounded-lg border border-line bg-white px-4 py-3 text-sm text-ink outline-none transition placeholder:text-muted/70 focus:border-coral focus:ring-2 focus:ring-coral/10"
                    >

                    @error('subject')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Message --}}
                <div>
                    <label for="message" class="mb-2 block text-xs font-semibold text-ink">
                        Tell me about your project
                    </label>

                    <textarea
                        id="message"
                        name="message"
                        rows="5"
                        required
                        placeholder="Write your message here..."
                        class="w-full resize-y rounded-lg border border-line bg-white px-4 py-3 text-sm text-ink outline-none transition placeholder:text-muted/70 focus:border-coral focus:ring-2 focus:ring-coral/10"
                    >{{ old('message') }}</textarea>

                    @error('message')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit button and success message --}}
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <button
                        type="submit"
                        class="inline-flex items-center gap-3 rounded-full bg-coral px-7 py-3.5 text-sm font-semibold text-ink transition hover:-translate-y-1 hover:bg-ink hover:text-white"
                    >
                        Send Message
                        <i class="fa-regular fa-paper-plane" aria-hidden="true"></i>
                    </button>

                    @if (session('success'))
                        <p class="text-sm font-medium text-green-700">
                            {{ session('success') }}
                        </p>
                    @endif
                </div>

            </form>
        </div>

    </div>
</section>

@endsection
