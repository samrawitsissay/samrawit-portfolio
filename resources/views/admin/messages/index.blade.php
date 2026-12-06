
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages | Admin</title>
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

<main class="mx-auto max-w-7xl px-6 py-12">

    <a href="{{ route('admin.dashboard') }}" class="text-sm text-muted hover:text-coral">
        <i class="fa-solid fa-arrow-left mr-2"></i> Dashboard
    </a>

    <div class="mt-6 mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="mb-2 font-mono text-xs uppercase tracking-widest text-coral">
                Portfolio Management
            </p>
            <h1 class="text-3xl font-bold">Contact Messages</h1>
            <p class="mt-2 text-sm text-muted">
                Messages submitted through your portfolio contact form.
            </p>
        </div>

        <div class="rounded-lg bg-white px-5 py-3 shadow-sm">
            <span class="text-sm text-muted">Total messages</span>
            <p class="text-2xl font-bold">{{ $messages->total() }}</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-line bg-white">
        @forelse($messages as $message)
            <div class="flex flex-col gap-4 border-b border-line p-5 last:border-b-0 sm:flex-row sm:items-center sm:justify-between">

                <div class="min-w-0">
                    <div class="mb-1 flex flex-wrap items-center gap-2">
                        <h2 class="font-semibold">{{ $message->name }}</h2>

                        @if($message->is_read)
                            <span class="rounded-full bg-gray-100 px-2 py-1 text-xs text-gray-600">
                                Read
                            </span>
                        @else
                            <span class="rounded-full bg-coral/15 px-2 py-1 text-xs font-semibold text-ink">
                                Unread
                            </span>
                        @endif
                    </div>

                    <p class="text-sm text-muted">{{ $message->email }}</p>
                    <p class="mt-2 truncate font-medium">{{ $message->subject }}</p>
                    <p class="mt-1 text-xs text-muted">
                        {{ $message->created_at->format('M d, Y · h:i A') }}
                    </p>
                </div>

                <div class="flex shrink-0 items-center gap-3">
                    <a href="{{ route('admin.messages.show', $message) }}"
                       class="rounded-lg bg-ink px-4 py-2 text-sm font-semibold text-white hover:bg-coral hover:text-ink">
                        View
                    </a>

                    <form action="{{ route('admin.messages.destroy', $message) }}"
                          method="POST"
                          onsubmit="return confirm('Delete this message permanently?')">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-lg border border-red-200 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-12 text-center">
                <i class="fa-regular fa-envelope mb-4 text-4xl text-muted"></i>
                <h2 class="font-semibold">No messages yet</h2>
                <p class="mt-2 text-sm text-muted">
                    Messages from your contact form will appear here.
                </p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $messages->links() }}
    </div>

</main>
</body>
</html>
