<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Management - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6 max-w-6xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-700">
                <i class="fas fa-users-cog text-blue-600"></i> User Management
            </h2>
            <p class="text-sm text-gray-400 mt-1">Manage staff accounts and roles</p>
        </div>
        <a href="{{ route('users.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 flex items-center gap-2">
            <i class="fas fa-user-plus"></i> Add New User
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 flex items-center gap-2">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 flex items-center gap-2">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    </div>
    @endif

    <!-- Stats Row -->
    @php
        $roleColors = [
            'Admin'        => 'bg-blue-100 text-blue-700',
            'Doctor'       => 'bg-green-100 text-green-700',
            'Nurse'        => 'bg-pink-100 text-pink-700',
            'Pharmacist'   => 'bg-yellow-100 text-yellow-700',
            'HR Staff'     => 'bg-teal-100 text-teal-700',
            'Receptionist' => 'bg-purple-100 text-purple-700',
        ];
        $roleCounts = [];
        foreach($roles as $r) {
            $roleCounts[$r->name] = \App\Models\User::role($r->name)->count();
        }
    @endphp

    <div class="grid grid-cols-3 md:grid-cols-6 gap-3 mb-6">
        @foreach($roles as $r)
        <div class="bg-white rounded-xl shadow-sm p-3 text-center">
            <p class="text-2xl font-bold text-gray-700">{{ $roleCounts[$r->name] ?? 0 }}</p>
            <span class="text-xs px-2 py-0.5 rounded-full {{ $roleColors[$r->name] ?? 'bg-gray-100 text-gray-600' }}">
                {{ $r->name }}
            </span>
        </div>
        @endforeach
    </div>

    <!-- Search & Filter -->
    <form method="GET" action="{{ route('users.index') }}" class="mb-4 flex gap-2 flex-wrap">
        <input type="text" name="search" value="{{ $search }}"
               placeholder="Search name or email..."
               class="flex-1 border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <select name="role" class="border rounded-lg px-3 py-2">
            <option value="">All Roles</option>
            @foreach($roles as $r)
                <option value="{{ $r->name }}" {{ $role == $r->name ? 'selected' : '' }}>
                    {{ $r->name }}
                </option>
            @endforeach
        </select>
        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg">Filter</button>
        <a href="{{ route('users.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded-lg">Clear</a>
    </form>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-blue-700 text-white">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3">Created</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($users as $user)
                @php $userRole = $user->getRoleNames()->first() ?? 'No Role'; @endphp
                <tr class="hover:bg-gray-50 {{ $user->id === auth()->id() ? 'bg-blue-50' : '' }}">
                    <td class="px-4 py-3 text-gray-500">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-xs font-bold
                                {{ $userRole == 'Admin' ? 'bg-blue-600' :
                                   ($userRole == 'Doctor' ? 'bg-green-600' :
                                   ($userRole == 'Nurse' ? 'bg-pink-600' :
                                   ($userRole == 'Pharmacist' ? 'bg-yellow-600' :
                                   ($userRole == 'HR Staff' ? 'bg-teal-600' : 'bg-purple-600')))) }}">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-semibold">{{ $user->name }}</p>
                                @if($user->id === auth()->id())
                                    <span class="text-xs text-blue-500">(You)</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-gray-600">{{ $user->email }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-medium
                            {{ $roleColors[$userRole] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ $userRole }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-400 text-xs">
                        {{ $user->created_at->format('d/m/Y') }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <a href="{{ route('users.show', $user) }}"
                               class="bg-blue-100 text-blue-700 px-3 py-1 rounded text-xs hover:bg-blue-200">
                                View
                            </a>
                            <a href="{{ route('users.edit', $user) }}"
                               class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded text-xs hover:bg-yellow-200">
                                Edit
                            </a>
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('users.destroy', $user) }}"
                                  onsubmit="return confirm('Delete {{ $user->name }}? This cannot be undone.')">
                                @csrf @method('DELETE')
                                <button class="bg-red-100 text-red-700 px-3 py-1 rounded text-xs hover:bg-red-200">
                                    Delete
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-4 py-10 text-center text-gray-400">
                        <i class="fas fa-users text-3xl mb-2 block"></i>
                        No users found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>
</div>
</body>
</html>