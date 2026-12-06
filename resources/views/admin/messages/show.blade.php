
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Message | Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body class="min-h-screen bg-paper text-ink">

<header class="bg-ink text-white">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">
        <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold">
            Samrawit <span class="text-coral">/ Admin</span>
        </a>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button class="text-sm text-coral hover:text-white">Logout</button>
        </form>
    </div>
</header>

<main class="mx-auto max-w-3xl px-6 py-12">

    <a href="{{ route('admin.messages.index') }}" class="text-sm text-muted hover:text-coral">
        <i class="fa-solid fa-arrow-left mr-2"></i> Back to messages
    </a>

    <div class="mt-6 rounded-xl border border-line bg-white p-6 shadow-sm sm:p-8">

        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <span class="rounded-full bg-green-50 px-3 py-1 text-xs text-green-700">
                {{ $message->is_read ? 'Read' : 'Unread' }}
            </span>

            <span class="text-xs text-muted">
                {{ $message->created_at->format('M d, Y · h:i A') }}
            </span>
        </div>

        <h1 class="mb-6 text-2xl font-bold">{{ $message->subject }}</h1>

        <div class="space-y-4 border-b border-line pb-6">
            <div>
                <p class="text-xs uppercase tracking-wider text-muted">From</p>
                <p class="mt-1 font-semibold">{{ $message->name }}</p>
            </div>

            <div>
                <p class="text-xs uppercase tracking-wider text-muted">Email</p>
                <a href="mailto:{{ $message->email }}" class="mt-1 inline-block text-coral hover:underline">
                    {{ $message->email }}
                </a>
            </div>
        </div>

        <div class="py-7">
            <p class="mb-3 text-xs uppercase tracking-wider text-muted">Message</p>
            <div class="whitespace-pre-line leading-7 text-ink">{{ $message->message }}</div>
        </div>

        <div class="flex flex-wrap gap-3 border-t border-line pt-6">
            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . $message->subject) }}"
               class="rounded-lg bg-coral px-5 py-3 text-sm font-semibold text-ink hover:opacity-80">
                <i class="fa-regular fa-paper-plane mr-2"></i> Reply by email
            </a>

            <form action="{{ route('admin.messages.toggleRead', $message) }}" method="POST">
                @csrf
                @method('PATCH')
                <button class="rounded-lg border border-line px-5 py-3 text-sm hover:border-coral">
                    {{ $message->is_read ? 'Mark as unread' : 'Mark as read' }}
                </button>
            </form>

            <form action="{{ route('admin.messages.destroy', $message) }}"
                  method="POST"
                  onsubmit="return confirm('Delete this message permanently?')">
                @csrf
                @method('DELETE')
                <button class="rounded-lg border border-red-200 px-5 py-3 text-sm text-red-600 hover:bg-red-50">
                    Delete
                </button>
            </form>
        </div>

    </div>
</main>
</body>
</html>
