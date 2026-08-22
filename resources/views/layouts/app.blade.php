<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hospital Management System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .nav-link { @apply flex items-center gap-2 px-4 py-2 text-sm rounded-lg transition-all duration-200; }
        .nav-link:hover { @apply bg-white bg-opacity-20; }
        .nav-link.active { @apply bg-white bg-opacity-25 font-semibold; }
        .sidebar-link { @apply flex items-center gap-3 px-4 py-3 text-sm text-gray-600 rounded-lg hover:bg-blue-50 hover:text-blue-700 transition-all; }
        .sidebar-link.active { @apply bg-blue-100 text-blue-700 font-semibold; }
    </style>
    @yield('head')
</head>
<body class="bg-gray-50 min-h-screen">

@php
    $user = auth()->user();
    $role = $user->getRoleNames()->first() ?? 'User';

    // Dashboard route based on role
    if ($user->hasRole('Admin')) $dashRoute = route('admin.dashboard');
    elseif ($user->hasRole('Doctor')) $dashRoute = route('doctor.dashboard');
    elseif ($user->hasRole('Nurse')) $dashRoute = route('nurse.dashboard');
    elseif ($user->hasRole('Pharmacist')) $dashRoute = route('pharmacist.dashboard');
    elseif ($user->hasRole('HR Staff')) $dashRoute = route('hr.dashboard');
    elseif ($user->hasRole('Receptionist')) $dashRoute = route('receptionist.dashboard');
    else $dashRoute = '/';

    // Nav color based on role
    $navColors = [
        'Admin'        => 'bg-blue-800',
        'Doctor'       => 'bg-green-700',
        'Nurse'        => 'bg-pink-600',
        'Pharmacist'   => 'bg-yellow-600',
        'HR Staff'     => 'bg-teal-700',
        'Receptionist' => 'bg-purple-700',
    ];
    $navColor = $navColors[$role] ?? 'bg-blue-800';

    $recentNotifications = $user->appNotifications()->take(6)->get();
    $unreadNotifCount = $user->appNotifications()->where('is_read', false)->count();
@endphp

<!-- Top Navbar -->
<nav class="{{ $navColor }} text-white shadow-lg">
    <div class="px-6 py-3 flex items-center justify-between">

        <!-- Left: Logo -->
        <div class="flex items-center gap-6">
            <div class="flex items-center gap-2">
                <div class="w-9 h-9 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-hospital text-white text-lg"></i>
                </div>
                <div>
                    <p class="font-bold text-base leading-tight">HMS</p>
                    <p class="text-xs text-white text-opacity-75 leading-tight">Hospital Management</p>
                </div>
            </div>

            <!-- Nav Links -->
            <div class="hidden md:flex items-center gap-1">
                <a href="{{ $dashRoute }}"
                   class="flex items-center gap-1.5 px-3 py-2 text-sm rounded-lg hover:bg-white hover:bg-opacity-20 {{ request()->routeIs('*.dashboard') ? 'bg-white bg-opacity-25 font-semibold' : '' }}">
                    <i class="fas fa-th-large text-xs"></i> Dashboard
                </a>

                @if(auth()->user()->employee)
                <a href="{{ route('attendances.my') }}"
                   class="flex items-center gap-1.5 px-3 py-2 text-sm rounded-lg hover:bg-white hover:bg-opacity-20 {{ request()->routeIs('attendances.my') ? 'bg-white bg-opacity-25 font-semibold' : '' }}">
                    <i class="fas fa-clock text-xs"></i> My Attendance
                </a>
                @endif

                @canany(['view patients', 'create patients'])
                <a href="{{ route('patients.index') }}"
                   class="flex items-center gap-1.5 px-3 py-2 text-sm rounded-lg hover:bg-white hover:bg-opacity-20 {{ request()->routeIs('patients.*') ? 'bg-white bg-opacity-25 font-semibold' : '' }}">
                    <i class="fas fa-users text-xs"></i> Patients
                </a>
                @endcanany

                @canany(['view patients', 'create patients'])
<a href="{{ route('queues.index') }}"
   class="flex items-center gap-1.5 px-3 py-2 text-sm rounded-lg hover:bg-white hover:bg-opacity-20 {{ request()->routeIs('queues.*') ? 'bg-white bg-opacity-25 font-semibold' : '' }}">
    <i class="fas fa-list-ol text-xs"></i> Queue
</a>
@endcanany

                @canany(['view appointments', 'create appointments'])
                <a href="{{ route('appointments.index') }}"
                   class="flex items-center gap-1.5 px-3 py-2 text-sm rounded-lg hover:bg-white hover:bg-opacity-20 {{ request()->routeIs('appointments.*') ? 'bg-white bg-opacity-25 font-semibold' : '' }}">
                    <i class="fas fa-calendar-alt text-xs"></i> Appointments
                </a>
                @endcanany

                @canany(['view medical_records', 'create medical_records'])
                <a href="{{ route('medical-records.index') }}"
                   class="flex items-center gap-1.5 px-3 py-2 text-sm rounded-lg hover:bg-white hover:bg-opacity-20 {{ request()->routeIs('medical-records.*') ? 'bg-white bg-opacity-25 font-semibold' : '' }}">
                    <i class="fas fa-file-medical text-xs"></i> EMR
                </a>
                @endcanany

                {{-- ✅ 新增 Lab Tests --}}
                @canany(['view medical_records', 'create medical_records'])
                <a href="{{ route('lab-tests.index') }}"
                   class="flex items-center gap-1.5 px-3 py-2 text-sm rounded-lg hover:bg-white hover:bg-opacity-20 {{ request()->routeIs('lab-tests.*') ? 'bg-white bg-opacity-25 font-semibold' : '' }}">
                    <i class="fas fa-flask text-xs"></i> Lab Tests
                </a>
                @endcanany

@canany(['view medical_records', 'create medical_records', 'view inventory'])
<a href="{{ route('prescriptions.index') }}" ...>
    <i class="fas fa-prescription text-xs"></i> Prescriptions
</a>
@endcanany

                @canany(['view inventory', 'create inventory'])
                <a href="{{ route('medicines.index') }}"
                   class="flex items-center gap-1.5 px-3 py-2 text-sm rounded-lg hover:bg-white hover:bg-opacity-20 {{ request()->routeIs('medicines.*') ? 'bg-white bg-opacity-25 font-semibold' : '' }}">
                    <i class="fas fa-pills text-xs"></i> Inventory
                </a>
                <a href="{{ route('suppliers.index') }}"
                   class="flex items-center gap-1.5 px-3 py-2 text-sm rounded-lg hover:bg-white hover:bg-opacity-20 {{ request()->routeIs('suppliers.*') ? 'bg-white bg-opacity-25 font-semibold' : '' }}">
                    <i class="fas fa-truck text-xs"></i> Suppliers
                </a>
                @endcanany

@can('view employees')
<a href="{{ route('employees.index') }}"
   class="flex items-center gap-1.5 px-3 py-2 text-sm rounded-lg hover:bg-white hover:bg-opacity-20 {{ request()->routeIs('employees.*') ? 'bg-white bg-opacity-25 font-semibold' : '' }}">
    <i class="fas fa-users text-xs"></i> Employees
</a>
@endcan

@canany(['view attendance', 'manage attendance'])
<a href="{{ route('attendances.index') }}"
   class="flex items-center gap-1.5 px-3 py-2 text-sm rounded-lg hover:bg-white hover:bg-opacity-20 {{ request()->routeIs('attendances.*') ? 'bg-white bg-opacity-25 font-semibold' : '' }}">
    <i class="fas fa-clock text-xs"></i> Attendance
</a>
@endcanany

@canany(['view attendance', 'manage attendance'])
<a href="{{ route('shifts.index') }}"
   class="flex items-center gap-1.5 px-3 py-2 text-sm rounded-lg hover:bg-white hover:bg-opacity-20 {{ request()->routeIs('shifts.*') ? 'bg-white bg-opacity-25 font-semibold' : '' }}">
    <i class="fas fa-calendar-week text-xs"></i> Shifts
</a>
@endcanany

@canany(['view payroll', 'manage payroll'])
<a href="{{ route('payrolls.index') }}"
   class="flex items-center gap-1.5 px-3 py-2 text-sm rounded-lg hover:bg-white hover:bg-opacity-20 {{ request()->routeIs('payrolls.*') ? 'bg-white bg-opacity-25 font-semibold' : '' }}">
    <i class="fas fa-money-bill-wave text-xs"></i> Payroll
</a>
@endcanany

@can('view bills')
<a href="{{ route('billing.index') }}"
   class="flex items-center gap-1.5 px-3 py-2 text-sm rounded-lg hover:bg-white hover:bg-opacity-20 {{ request()->routeIs('billing.*') ? 'bg-white bg-opacity-25 font-semibold' : '' }}">
    <i class="fas fa-file-invoice-dollar text-xs"></i> Billing
</a>
@endcan

                @can('view reports')
                <a href="{{ route('analytics.index') }}"
                   class="flex items-center gap-1.5 px-3 py-2 text-sm rounded-lg hover:bg-white hover:bg-opacity-20 {{ request()->routeIs('analytics.*') ? 'bg-white bg-opacity-25 font-semibold' : '' }}">
                    <i class="fas fa-chart-bar text-xs"></i> Reports
                </a>
                @endcan

                @can('view users')
<a href="{{ route('users.index') }}"
   class="flex items-center gap-1.5 px-3 py-2 text-sm rounded-lg hover:bg-white hover:bg-opacity-20 {{ request()->routeIs('users.*') ? 'bg-white bg-opacity-25 font-semibold' : '' }}">
    <i class="fas fa-users-cog text-xs"></i> Users
</a>
@endcan
            </div>
        </div>

        <!-- Right: Bell + User + Logout -->
        <div class="flex items-center gap-2">
            <div class="relative">
                <button type="button" id="notifBellBtn" onclick="toggleNotifDropdown(event)"
                        class="relative w-8 h-8 bg-white bg-opacity-20 rounded-lg flex items-center justify-center hover:bg-opacity-30">
                    <i class="fas fa-bell text-sm"></i>
                    @if($unreadNotifCount > 0)
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] leading-none rounded-full min-w-[16px] h-4 flex items-center justify-center px-1">
                        {{ $unreadNotifCount > 9 ? '9+' : $unreadNotifCount }}
                    </span>
                    @endif
                </button>

                <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white text-gray-700 rounded-lg shadow-xl z-50 max-h-96 overflow-y-auto">
                    <div class="flex justify-between items-center px-4 py-2.5 border-b">
                        <span class="font-semibold text-sm">Notifications</span>
                        @if($unreadNotifCount > 0)
                        <form method="POST" action="{{ route('notifications.read-all') }}">
                            @csrf
                            <button class="text-xs text-blue-600 hover:underline">Mark all as read</button>
                        </form>
                        @endif
                    </div>
                    @forelse($recentNotifications as $n)
                    <div class="px-4 py-2.5 border-b last:border-0 {{ $n->is_read ? '' : 'bg-blue-50' }}">
                        <p class="text-sm font-medium text-gray-800">{{ $n->title }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">{{ Illuminate\Support\Str::limit($n->message, 70) }}</p>
                        <div class="flex justify-between items-center mt-1">
                            <span class="text-[11px] text-gray-400">{{ $n->created_at->diffForHumans() }}</span>
                            @unless($n->is_read)
                            <form method="POST" action="{{ route('notifications.read', $n) }}">
                                @csrf
                                <button class="text-[11px] text-blue-600 hover:underline">Mark read</button>
                            </form>
                            @endunless
                        </div>
                    </div>
                    @empty
                    <p class="text-center text-gray-400 text-sm py-6">No notifications</p>
                    @endforelse
                    <a href="{{ route('notifications.index') }}"
                       class="block text-center text-xs text-blue-600 hover:underline py-2 border-t">
                        View All Notifications
                    </a>
                </div>
            </div>
            <script>
                function toggleNotifDropdown(e) {
                    e.stopPropagation();
                    document.getElementById('notifDropdown').classList.toggle('hidden');
                }
                document.addEventListener('click', function (e) {
                    const dropdown = document.getElementById('notifDropdown');
                    const btn = document.getElementById('notifBellBtn');
                    if (dropdown && !dropdown.classList.contains('hidden') && !btn.contains(e.target) && !dropdown.contains(e.target)) {
                        dropdown.classList.add('hidden');
                    }
                });
            </script>

            <div class="flex items-center gap-2 bg-white bg-opacity-20 px-3 py-1.5 rounded-lg">
                <div class="w-7 h-7 bg-white bg-opacity-30 rounded-full flex items-center justify-center">
                    <i class="fas fa-user text-xs"></i>
                </div>
                <div class="hidden md:block">
                    <p class="text-xs font-semibold leading-tight">{{ $user->name }}</p>
                    <p class="text-xs text-white text-opacity-75 leading-tight">{{ $role }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-8 h-8 bg-red-500 bg-opacity-80 rounded-lg flex items-center justify-center hover:bg-opacity-100 transition-all"
                        title="Logout">
                    <i class="fas fa-sign-out-alt text-sm"></i>
                </button>
            </form>
        </div>

    </div>
</nav>

<!-- Page Content -->
<main class="p-6">
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    @yield('content')
</main>

@yield('scripts')
</body>
</html>