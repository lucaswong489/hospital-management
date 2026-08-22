<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Profile - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6 max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">User Profile</h2>
        <div class="flex gap-2">
            <a href="{{ route('users.edit', $user) }}"
               class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 text-sm flex items-center gap-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('users.index') }}"
               class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 text-sm">
                ← Back
            </a>
        </div>
    </div>

    @php
        $userRole = $user->getRoleNames()->first() ?? 'No Role';
        $roleColors = [
            'Admin'        => ['bg' => 'bg-blue-600',   'light' => 'bg-blue-100 text-blue-700'],
            'Doctor'       => ['bg' => 'bg-green-600',  'light' => 'bg-green-100 text-green-700'],
            'Nurse'        => ['bg' => 'bg-pink-600',   'light' => 'bg-pink-100 text-pink-700'],
            'Pharmacist'   => ['bg' => 'bg-yellow-600', 'light' => 'bg-yellow-100 text-yellow-700'],
            'HR Staff'     => ['bg' => 'bg-teal-600',   'light' => 'bg-teal-100 text-teal-700'],
            'Receptionist' => ['bg' => 'bg-purple-600', 'light' => 'bg-purple-100 text-purple-700'],
        ];
        $color = $roleColors[$userRole] ?? ['bg' => 'bg-gray-600', 'light' => 'bg-gray-100 text-gray-700'];
    @endphp

    <div class="bg-white rounded-xl shadow-sm p-6">

        <!-- Avatar & Basic Info -->
        <div class="flex items-center gap-4 mb-6 pb-6 border-b">
            <div class="w-20 h-20 rounded-full {{ $color['bg'] }} flex items-center justify-center text-white text-3xl font-bold">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h3 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h3>
                <p class="text-gray-500 text-sm mt-1">{{ $user->email }}</p>
                <span class="inline-block mt-2 px-3 py-1 rounded-full text-sm font-semibold {{ $color['light'] }}">
                    {{ $userRole }}
                </span>
                @if($user->id === auth()->id())
                    <span class="ml-2 text-xs text-blue-500 bg-blue-50 px-2 py-1 rounded-full">
                        (Your Account)
                    </span>
                @endif
            </div>
        </div>

        <!-- Details -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">User ID</p>
                <p class="font-semibold mt-1">#{{ $user->id }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Role</p>
                <p class="font-semibold mt-1">{{ $userRole }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Account Created</p>
                <p class="font-semibold mt-1">{{ $user->created_at->format('d M Y') }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-wide">Last Updated</p>
                <p class="font-semibold mt-1">{{ $user->updated_at->format('d M Y') }}</p>
            </div>
        </div>

        <!-- Permissions -->
        <div class="mt-6 pt-6 border-t">
            <p class="text-sm font-semibold text-gray-700 mb-3">
                <i class="fas fa-shield-alt text-blue-500"></i> Permissions
            </p>
            <div class="flex flex-wrap gap-2">
                @foreach($user->getAllPermissions() as $permission)
                <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-xs">
                    {{ $permission->name }}
                </span>
                @endforeach
            </div>
        </div>

    </div>
</div>
</body>
</html>