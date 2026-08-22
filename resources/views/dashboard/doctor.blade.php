@extends('layouts.app')
@section('title', 'Doctor Dashboard')
@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Welcome, {{ auth()->user()->name }} 👨‍⚕️</h2>
            <p class="text-gray-500 text-sm mt-1">{{ now()->format('l, d F Y') }}</p>
        </div>
        <a href="{{ route('medical-records.create') }}"
           class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700 flex items-center gap-2">
            <i class="fas fa-plus"></i> New Medical Record
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Today's Appointments</p>
                    <p class="text-3xl font-bold text-green-600">{{ $data['my_appointments'] }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar-check text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">My Medical Records</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $data['total_records'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-file-medical text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Today's Schedule -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
            <i class="fas fa-clock text-green-600"></i> Today's Schedule
        </h3>
        @php
            $myAppts = \App\Models\Appointment::with(['patient', 'vital'])
                ->where('user_id', auth()->id())
                ->whereDate('appointment_date', today())
                ->orderBy('appointment_time')->get();
        @endphp
        @forelse($myAppts as $appt)
        <div class="flex items-center gap-4 p-3 rounded-lg hover:bg-gray-50 border-b last:border-0">
            <div class="w-14 text-center bg-green-100 rounded-lg py-2">
                <p class="text-sm font-bold text-green-700">{{ \Carbon\Carbon::parse($appt->appointment_time)->format('H:i') }}</p>
            </div>
            <div class="flex-1">
                <p class="font-semibold">{{ $appt->patient->full_name }}</p>
                <p class="text-xs text-gray-400">{{ $appt->patient->patient_id }} · {{ $appt->purpose ?? 'General Checkup' }}</p>
            </div>
            @php $colors = ['Pending'=>'bg-yellow-100 text-yellow-700','Confirmed'=>'bg-green-100 text-green-700','Cancelled'=>'bg-red-100 text-red-700','Completed'=>'bg-blue-100 text-blue-700']; @endphp
            <span class="px-2 py-1 rounded-full text-xs {{ $colors[$appt->status] ?? '' }}">{{ $appt->status }}</span>

            <!-- ✅ 已替换按钮 -->
            <a href="{{ route('vitals.show', $appt->id) }}"
               class="bg-green-600 text-white px-3 py-1 rounded-lg text-xs hover:bg-green-700 flex items-center gap-1">
                <i class="fas fa-stethoscope"></i>
                @if($appt->vital)
                    <span class="text-green-200">✓</span> Consult
                @else
                    Consult (No Vitals)
                @endif
            </a>

        </div>
        @empty
        <p class="text-center text-gray-400 py-8">No appointments today 🎉</p>
        @endforelse
    </div>
</div>
@endsection