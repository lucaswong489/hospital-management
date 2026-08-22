<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Notifications - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6 max-w-3xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">
            <i class="fas fa-bell text-blue-600"></i> Notifications
        </h2>
        @if($notifications->where('is_read', false)->count())
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm">
                Mark all as read
            </button>
        </form>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow divide-y divide-gray-100">
        @forelse($notifications as $n)
        <div class="p-4 flex items-start justify-between gap-3 {{ $n->is_read ? '' : 'bg-blue-50' }}">
            <div class="flex items-start gap-3">
                @php
                    $typeIcons = ['Appointment' => 'fa-calendar-alt text-green-600', 'Billing' => 'fa-file-invoice-dollar text-yellow-600',
                                  'Inventory' => 'fa-pills text-red-600', 'System' => 'fa-flask text-blue-600'];
                @endphp
                <div class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center flex-shrink-0">
                    <i class="fas {{ $typeIcons[$n->type] ?? 'fa-bell text-gray-500' }} text-sm"></i>
                </div>
                <div>
                    <p class="font-semibold text-sm text-gray-800">
                        {{ $n->title }}
                        @unless($n->is_read)
                        <span class="w-2 h-2 bg-blue-500 rounded-full inline-block ml-1"></span>
                        @endunless
                    </p>
                    <p class="text-sm text-gray-600 mt-0.5">{{ $n->message }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $n->created_at->diffForHumans() }}</p>
                </div>
            </div>
            @unless($n->is_read)
            <form method="POST" action="{{ route('notifications.read', $n) }}">
                @csrf
                <button class="text-blue-600 text-xs hover:underline whitespace-nowrap">Mark as read</button>
            </form>
            @endunless
        </div>
        @empty
        <p class="text-center text-gray-400 py-10">No notifications yet.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $notifications->links() }}</div>
</div>
</body>
</html>
