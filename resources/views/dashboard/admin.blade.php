@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">

    <!-- Welcome Bar -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Welcome back, {{ auth()->user()->name }} 👋</h2>
            <p class="text-gray-500 text-sm mt-1">{{ now()->format('l, d F Y') }}</p>
        </div>

        <div class="flex gap-2">

            @can('create patients')
            <a href="{{ route('patients.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 flex items-center gap-2">
                <i class="fas fa-user-plus"></i> New Patient
            </a>
            @endcan

            @can('create appointments')
            <a href="{{ route('appointments.create') }}"
               class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700 flex items-center gap-2">
                <i class="fas fa-calendar-plus"></i> New Appointment
            </a>
            @endcan

            <!-- ✅ NEW: Quick Access Users -->
            @can('view users')
            <a href="{{ route('users.index') }}"
               class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-gray-200 flex items-center gap-2">
                <i class="fas fa-users-cog"></i> Users
            </a>
            @endcan

        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">

        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-blue-500 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Total Patients</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $data['total_patients'] }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-green-500 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Appointments</p>
                    <p class="text-2xl font-bold text-green-600">{{ $data['total_appointments'] }}</p>
                </div>
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-check text-green-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-purple-500 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Employees</p>
                    <p class="text-2xl font-bold text-purple-600">{{ $data['total_employees'] }}</p>
                </div>
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-tie text-purple-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-yellow-500 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Medicines</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ $data['total_medicines'] }}</p>
                </div>
                <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-pills text-yellow-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-red-500 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Low Stock</p>
                    <p class="text-2xl font-bold text-red-600">{{ $data['low_stock'] }}</p>
                </div>
                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-red-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-indigo-500 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Total Bills</p>
                    <p class="text-2xl font-bold text-indigo-600">{{ $data['total_bills'] }}</p>
                </div>
                <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-file-invoice text-indigo-600"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- Bottom Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Recent Patients -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-gray-700 flex items-center gap-2">
                    <i class="fas fa-users text-blue-600"></i> Recent Patients
                </h3>
                <a href="{{ route('patients.index') }}" class="text-blue-600 text-sm hover:underline">View All →</a>
            </div>

            @php $recentPatients = \App\Models\Patient::latest()->take(5)->get(); @endphp

            <table class="w-full text-sm">
                <thead>
                    <tr class="text-gray-500 text-xs border-b">
                        <th class="pb-2 text-left">Patient</th>
                        <th class="pb-2 text-left">Gender</th>
                        <th class="pb-2 text-left">Type</th>
                        <th class="pb-2 text-left">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-50">
                    @forelse($recentPatients as $p)
                    <tr class="hover:bg-gray-50">
                        <td class="py-2">
                            <a href="{{ route('patients.show', $p) }}" class="font-semibold text-blue-600 hover:underline">
                                {{ $p->full_name }}
                            </a>
                            <p class="text-xs text-gray-400">{{ $p->patient_id }}</p>
                        </td>
                        <td class="py-2 text-gray-600">{{ $p->gender }}</td>
                        <td class="py-2">
                            <span class="px-2 py-0.5 rounded-full text-xs {{ $p->patient_type === 'Inpatient' ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600' }}">
                                {{ $p->patient_type ?? 'Outpatient' }}
                            </span>
                        </td>
                        <td class="py-2">
                            <span class="px-2 py-0.5 rounded-full text-xs {{ $p->status === 'Active' ? 'bg-blue-100 text-blue-600' : 'bg-gray-100 text-gray-600' }}">
                                {{ $p->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="py-4 text-center text-gray-400">No patients yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Today's Appointments -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-gray-700 flex items-center gap-2">
                    <i class="fas fa-calendar-day text-green-600"></i> Today's Appointments
                </h3>
                <a href="{{ route('appointments.index') }}" class="text-blue-600 text-sm hover:underline">View All →</a>
            </div>

            @php
                $todayAppts = \App\Models\Appointment::with(['patient','doctor'])
                    ->whereDate('appointment_date', today())
                    ->orderBy('appointment_time')
                    ->take(5)->get();
            @endphp

            @forelse($todayAppts as $appt)
            <div class="flex items-center gap-3 py-2 border-b border-gray-50 last:border-0">
                <div class="w-12 text-center">
                    <p class="text-xs font-bold text-blue-600">
                        {{ \Carbon\Carbon::parse($appt->appointment_time)->format('H:i') }}
                    </p>
                </div>

                <div class="flex-1">
                    <p class="font-semibold text-sm">{{ $appt->patient->full_name }}</p>
                    <p class="text-xs text-gray-400">{{ $appt->doctor->name }} · {{ $appt->purpose ?? 'General' }}</p>
                </div>

                @php
                    $colors = [
                        'Pending'=>'bg-yellow-100 text-yellow-700',
                        'Confirmed'=>'bg-green-100 text-green-700',
                        'Cancelled'=>'bg-red-100 text-red-700',
                        'Completed'=>'bg-blue-100 text-blue-700'
                    ];
                @endphp

                <span class="px-2 py-0.5 rounded-full text-xs {{ $colors[$appt->status] ?? '' }}">
                    {{ $appt->status }}
                </span>
            </div>
            @empty
            <p class="text-center text-gray-400 py-4 text-sm">No appointments today</p>
            @endforelse
        </div>

    </div>

</div>
@endsection