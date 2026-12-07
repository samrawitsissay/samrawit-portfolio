
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Samrawit Sissay | Full-Stack Developer')</title>
    <meta name="description" content="@yield('description', 'Portfolio of Samrawit Sissay — Full-Stack Developer and AI Enthusiast.')">

    <meta name="theme-color" content="#171717">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        [x-cloak] {
            display: none !important;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            background-color: #F4F0E9;
            color: #171717;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="min-h-screen bg-ink font-body text-paper antialiased">
 @if (!request()->is('admin*'))
    <!-- Header -->
    <header
        x-data="{ menuOpen: false }"
        class="fixed inset-x-0 top-0 z-50 border-b border-white/10 bg-ink/95 text-white backdrop-blur-md"
    >

        <nav class="mx-auto flex max-w-6xl items-center justify-between gap-6 px-6 py-4 lg:px-10">

            <!-- Logo -->
            <a href="{{ route('home') }}" aria-label="Home" class="shrink-0">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Samrawit Sissay logo"
                    class="h-12 w-12 object-contain"
                >
            </a>

          
<!-- Desktop Navigation -->
<div class="hidden items-center gap-1 rounded-full border border-white/10 bg-white/5 p-1.5 text-sm text-white/75 lg:flex">

    <a href="{{ route('home') }}"
       class="rounded-full px-4 py-2 transition duration-300 hover:bg-white/10 hover:text-coral">
        Home
    </a>

   

    <a href="{{ route('home') }}#about"
       class="rounded-full px-4 py-2 transition duration-300 hover:bg-white/10 hover:text-coral">
        About
    </a>
     <a href="{{ route('home') }}#work"
       class="rounded-full px-4 py-2 transition duration-300 hover:bg-white/10 hover:text-coral">
        Work
    </a>
<a href="{{ route('home') }}#expertise"
   class="rounded-full px-4 py-2 transition duration-300 hover:bg-white/10 hover:text-coral">
    Expertise
</a>
    <a href="{{ route('home') }}#experience"
       class="rounded-full px-4 py-2 transition duration-300 hover:bg-white/10 hover:text-coral">
        Experience
    </a>

    <a href="{{ route('home') }}#education"
       class="rounded-full px-4 py-2 transition duration-300 hover:bg-white/10 hover:text-coral">
        Education
    </a>

    <a href="{{ route('home') }}#certifications"
       class="rounded-full px-4 py-2 transition duration-300 hover:bg-white/10 hover:text-coral">
        Certifications
    </a>

</div>

<!-- Contact Button -->
<a
    href="{{ route('home') }}#contact"
    class="hidden shrink-0 items-center rounded-full bg-coral px-6 py-3 text-sm font-bold text-ink shadow-lg shadow-coral/10 transition duration-300 hover:-translate-y-1 hover:bg-white hover:shadow-xl lg:inline-flex"
>
    Let's Talk <span class="ml-2">↗</span>
</a>

            <!-- Mobile Menu Button -->
            <button
                type="button"
                class="text-2xl text-white transition hover:text-coral lg:hidden"
                @click="menuOpen = !menuOpen"
                :aria-expanded="menuOpen"
                aria-label="Toggle navigation"
            >
                <i :class="menuOpen ? 'fa-solid fa-xmark' : 'fa-solid fa-bars'"></i>
            </button>
        </nav>


<!-- Mobile Navigation -->
<div
    class="border-t border-white/10 bg-ink/95 px-6 py-5 shadow-xl lg:hidden"
    x-show="menuOpen"
    x-transition
    x-cloak
>
    <div class="mx-auto flex max-w-6xl flex-col gap-2 text-sm text-white/80">

        <a @click="menuOpen = false" href="{{ route('home') }}"
           class="rounded-xl px-4 py-3 transition hover:bg-white/10 hover:text-coral">
            Home
        </a>


        <a @click="menuOpen = false" href="{{ route('home') }}#about"
           class="rounded-xl px-4 py-3 transition hover:bg-white/10 hover:text-coral">
            About
        </a>
        
        <a @click="menuOpen = false" href="{{ route('home') }}#work"
           class="rounded-xl px-4 py-3 transition hover:bg-white/10 hover:text-coral">
            Work
        </a>
<a @click="menuOpen = false" href="{{ route('home') }}#expertise"
   class="rounded-xl px-4 py-3 transition hover:bg-white/10 hover:text-coral">
    Expertise
</a>
        <a @click="menuOpen = false" href="{{ route('home') }}#experience"
           class="rounded-xl px-4 py-3 transition hover:bg-white/10 hover:text-coral">
            Experience
        </a>

        <a @click="menuOpen = false" href="{{ route('home') }}#education"
           class="rounded-xl px-4 py-3 transition hover:bg-white/10 hover:text-coral">
            Education
        </a>

        <a @click="menuOpen = false" href="{{ route('home') }}#certifications"
           class="rounded-xl px-4 py-3 transition hover:bg-white/10 hover:text-coral">
            Certifications
        </a>

        <a @click="menuOpen = false" href="{{ route('home') }}#contact"
           class="mt-2 rounded-xl bg-coral px-4 py-3 text-center font-bold text-ink transition hover:bg-white">
            Let's Talk ↗
        </a>

    </div>
</div>

    </header>
@endif
    <!-- Page Content -->
<main class="min-h-screen bg-ink">
    @yield('content')
</main>



{{-- FOOTER --}}
<footer class="border-t border-white/10 bg-ink px-6 py-10 text-paper lg:px-10">
    <div class="mx-auto max-w-6xl">

        <div class="grid gap-10 border-b border-white/10 pb-10 sm:grid-cols-2 lg:grid-cols-3">

            {{-- BRAND --}}
            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <img
                        src="{{ asset('images/logo.png') }}"
                        alt="Samrawit Sissay"
                        class="h-10 w-10 object-contain"
                    >

                    <span class="font-display text-lg font-semibold">
                        Samrawit Sissay<span class="text-coral"></span>
                    </span>
                </a>

                <p class="mt-4 max-w-xs text-sm leading-7 text-white/45">
                    Full-Stack Developer and AI Enthusiast
                    building practical digital solutions.
                </p>
            </div>

            {{-- QUICK LINKS --}}
            <div>
                <h3 class="font-mono text-xs uppercase tracking-[0.2em] text-coral">
                    Explore
                </h3>

                <div class="mt-5 grid grid-cols-2 gap-x-6 gap-y-3 text-sm text-white/55">
                    <a href="{{ route('home') }}#about" class="transition hover:text-coral">About</a>
                    <a href="{{ route('home') }}#work" class="transition hover:text-coral">Projects</a>
                    <a href="{{ route('home') }}#expertise" class="transition hover:text-coral">Expertise</a>
                    <a href="{{ route('home') }}#experience" class="transition hover:text-coral">Experience</a>
                    <a href="{{ route('home') }}#education" class="transition hover:text-coral">Education</a>
                    <a href="{{ route('home') }}#certifications" class="transition hover:text-coral">Certifications</a>
                </div>
            </div>

            {{-- SOCIAL LINKS --}}
            <div>
                <h3 class="font-mono text-xs uppercase tracking-[0.2em] text-coral">
                    Let's Connect
                </h3>

                <div class="mt-5 flex gap-3">

                    {{-- EMAIL --}}
                    <a
                        href="mailto:samrawitsissayg.michael@gmail.com"
                        aria-label="Email"
                        title="Email"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-white/15 text-white/70 transition hover:border-coral hover:bg-coral hover:text-ink"
                    >
                        <i class="fa-regular fa-envelope"></i>
                    </a>

                    {{-- GITHUB --}}
                    <a
                        href="https://github.com/samrawitsissay"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="GitHub"
                        title="GitHub"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-white/15 text-white/70 transition hover:border-coral hover:bg-coral hover:text-ink"
                    >
                        <i class="fa-brands fa-github"></i>
                    </a>

                    {{-- LINKEDIN --}}
                    <a
                        href="https://www.linkedin.com/in/samrawit-sissay-646556294"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="LinkedIn"
                        title="LinkedIn"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-white/15 text-white/70 transition hover:border-coral hover:bg-coral hover:text-ink"
                    >
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>

                </div>
            </div>

        </div>

        {{-- COPYRIGHT --}}
        <div class="flex flex-col items-center justify-between gap-3 pt-6 text-center sm:flex-row sm:text-left">
            <p class="text-xs text-white/40">
                © {{ date('Y') }} Samrawit Sissay. All rights reserved.
            </p>

            <a
                href="{{ route('home') }}"
                class="text-xs text-white/40 transition hover:text-coral"
            >
                Back to top ↑
            </a>
        </div>

    </div>
</footer>


</body>
</html>
