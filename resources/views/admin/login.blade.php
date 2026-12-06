<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#171717">
    <title>Admin Login | Samrawit Sissay</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen bg-paper text-ink flex items-center justify-center px-5 py-12">

    <div class="w-full max-w-md">

        <a href="{{ route('home') }}"
           class="inline-flex items-center gap-2 text-sm text-muted hover:text-coral transition mb-8">
            <i class="fa-solid fa-arrow-left"></i>
            Back to portfolio
        </a>

        <div class="bg-white border border-line rounded-2xl p-8 sm:p-10 shadow-sm">

            <div class="mb-8">
                <p class="font-mono text-xs tracking-[0.2em] uppercase text-coral mb-3">
                    Private Area
                </p>

                <h1 class="font-heading text-3xl font-bold">
                    Admin Login
                </h1>

                <p class="text-muted text-sm mt-2">
                    Sign in to manage your portfolio.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold mb-2">
                        Email address
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="your@email.com"
                        class="w-full rounded-lg border border-line bg-paper px-4 py-3 text-sm outline-none focus:border-coral focus:ring-2 focus:ring-coral/20"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        required
                        autocomplete="current-password"
                        placeholder="Enter your password"
                        class="w-full rounded-lg border border-line bg-paper px-4 py-3 text-sm outline-none focus:border-coral focus:ring-2 focus:ring-coral/20"
                    >
                </div>

                <label class="flex items-center gap-2 text-sm text-muted">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        class="rounded border-line text-coral focus:ring-coral"
                    >
                    Remember me
                </label>

                <button
                    type="submit"
                    class="w-full rounded-lg bg-ink px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-coral"
                >
                    Sign In
                    <i class="fa-solid fa-arrow-right ml-2"></i>
                </button>
            </form>

            <p class="text-center text-xs text-muted mt-8">
                Authorized access only.
            </p>
        </div>

        <p class="text-center text-xs text-muted mt-6">
            &copy; {{ date('Y') }} Samrawit Sissay
        </p>

    </div>

</body>
</html>