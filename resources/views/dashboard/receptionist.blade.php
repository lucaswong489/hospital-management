@extends('layouts.app')
@section('title', 'Receptionist Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                Welcome, {{ auth()->user()->name }} 😊
            </h2>
            <p class="text-gray-500 text-sm mt-1">
                {{ now()->format('l, d F Y') }}
            </p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('patients.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 flex items-center gap-2">
                <i class="fas fa-user-plus"></i> New Patient
            </a>
            <a href="{{ route('appointments.create') }}"
               class="bg-purple-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-purple-700 flex items-center gap-2">
                <i class="fas fa-calendar-plus"></i> Book Appointment
            </a>
        </div>
    </div>

    {{-- ✅ Quick Access --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <a href="{{ route('patients.create') }}"
           class="bg-blue-50 text-blue-700 p-4 rounded-xl text-center hover:bg-blue-100 transition-all">
            <i class="fas fa-user-plus text-2xl mb-2 block"></i>
            <span class="text-sm font-medium">New Patient</span>
        </a>

        <a href="{{ route('appointments.create') }}"
           class="bg-purple-50 text-purple-700 p-4 rounded-xl text-center hover:bg-purple-100 transition-all">
            <i class="fas fa-calendar-plus text-2xl mb-2 block"></i>
            <span class="text-sm font-medium">Appointment</span>
        </a>

        {{-- ✅ 新加 Queue 按钮 --}}
        <a href="{{ route('queues.index') }}"
           class="bg-orange-50 text-orange-700 p-4 rounded-xl text-center hover:bg-orange-100 transition-all">
            <i class="fas fa-list-ol text-2xl mb-2 block"></i>
            <span class="text-sm font-medium">Queue</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Total Patients</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $data['total_patients'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Today's Appointments</p>
                    <p class="text-3xl font-bold text-green-600">{{ $data['today_appointments'] }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar-day text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Pending Appointments</p>
                    <p class="text-3xl font-bold text-yellow-600">{{ $data['pending_appointments'] }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-semibold text-gray-700 flex items-center gap-2">
                <i class="fas fa-calendar-day text-purple-600"></i> Today's Appointments
            </h3>
            <a href="{{ route('appointments.index') }}"
               class="text-blue-600 text-sm hover:underline">
                View All →
            </a>
        </div>

        @php
            $todayAppts = \App\Models\Appointment::with(['patient','doctor'])
                ->whereDate('appointment_date', today())
                ->orderBy('appointment_time')->get();
        @endphp

        @forelse($todayAppts as $appt)
        <div class="flex items-center gap-4 p-3 rounded-lg hover:bg-gray-50 border-b last:border-0">
            <div class="w-14 text-center bg-purple-100 rounded-lg py-2">
                <p class="text-sm font-bold text-purple-700">
                    {{ \Carbon\Carbon::parse($appt->appointment_time)->format('H:i') }}
                </p>
            </div>

            <div class="flex-1">
                <p class="font-semibold">{{ $appt->patient->full_name }}</p>
                <p class="text-xs text-gray-400">
                    {{ $appt->doctor->name }} · {{ $appt->purpose ?? 'General' }}
                </p>
            </div>

            @php
                $colors = [
                    'Pending'=>'bg-yellow-100 text-yellow-700',
                    'Confirmed'=>'bg-green-100 text-green-700',
                    'Cancelled'=>'bg-red-100 text-red-700',
                    'Completed'=>'bg-blue-100 text-blue-700'
                ];
            @endphp

            <span class="px-2 py-1 rounded-full text-xs {{ $colors[$appt->status] ?? '' }}">
                {{ $appt->status }}
            </span>

            <a href="{{ route('appointments.edit', $appt) }}"
               class="bg-purple-100 text-purple-700 px-3 py-1 rounded-lg text-xs hover:bg-purple-200">
                Edit
            </a>
        </div>
        @empty
        <p class="text-center text-gray-400 py-8">
            No appointments today
        </p>
        @endforelse
    </div>
</div>
@endsection