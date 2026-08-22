@extends('layouts.app')
@section('title', 'Nurse Dashboard')
@section('content')
<div class="max-w-7xl mx-auto">

    <!-- Header -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Welcome, {{ auth()->user()->name }} 👩‍⚕️</h2>
        <p class="text-gray-500 text-sm mt-1">{{ now()->format('l, d F Y') }}</p>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-pink-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Total Patients</p>
                    <p class="text-3xl font-bold text-pink-600">{{ $data['total_patients'] }}</p>
                </div>
                <div class="w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-pink-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Today's Appointments</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $data['today_appointments'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar-day text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Walk-in / Queue Today</p>
                    <p class="text-3xl font-bold text-orange-600">{{ $data['walkin_queue'] }}</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-list-ol text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Section 1: Appointment Patients -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <i class="fas fa-calendar-check text-blue-600"></i>
                Today's Appointment Patients
            </h3>
            @php
                $todayAppts = \App\Models\Appointment::with(['patient', 'doctor', 'vital'])
                    ->whereDate('appointment_date', today())
                    ->orderBy('appointment_time')
                    ->get();
            @endphp
            @forelse($todayAppts as $appt)
            <div class="flex items-center gap-3 p-3 border-b last:border-0 hover:bg-gray-50 rounded-lg">
                <div class="w-14 text-center bg-blue-100 rounded-lg py-2 flex-shrink-0">
                    <p class="text-xs font-bold text-blue-700">
                        {{ \Carbon\Carbon::parse($appt->appointment_time)->format('H:i') }}
                    </p>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-sm truncate">{{ $appt->patient->full_name }}</p>
                    <p class="text-xs text-gray-400">{{ $appt->patient->patient_id }} · Dr. {{ $appt->doctor->name }}</p>
                </div>
                @php $colors = ['Pending'=>'bg-yellow-100 text-yellow-700','Confirmed'=>'bg-green-100 text-green-700','Cancelled'=>'bg-red-100 text-red-700','Completed'=>'bg-blue-100 text-blue-700']; @endphp
                <span class="px-2 py-0.5 rounded-full text-xs {{ $colors[$appt->status] ?? '' }} flex-shrink-0">
                    {{ $appt->status }}
                </span>
                <a href="{{ route('vitals.create', ['appointment_id' => $appt->id]) }}"
                   class="flex-shrink-0 text-xs px-3 py-1.5 rounded-lg flex items-center gap-1
                       {{ $appt->vital ? 'bg-green-100 text-green-700' : 'bg-pink-600 text-white hover:bg-pink-700' }}">
                    <i class="fas fa-heartbeat"></i>
                    {{ $appt->vital ? '✓ Done' : 'Record' }}
                </a>
            </div>
            @empty
            <p class="text-center text-gray-400 py-6 text-sm">No appointments today</p>
            @endforelse
        </div>

        <!-- Section 2: Walk-in Queue (No Appointment) -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <i class="fas fa-list-ol text-orange-600"></i>
                Walk-in Queue
                <span class="text-xs text-gray-400 font-normal">(No Appointment)</span>
            </h3>
            @php
                $walkInQueues = \App\Models\Queue::with(['patient', 'vital'])
                    ->whereDate('queue_date', today())
                    ->whereNull('appointment_id')
                    ->whereNotIn('status', ['Completed', 'Skipped'])
                    ->orderBy('priority', 'desc')
                    ->orderBy('id')
                    ->get();
            @endphp
            @forelse($walkInQueues as $queue)
            <div class="flex items-center gap-3 p-3 border-b last:border-0 hover:bg-gray-50 rounded-lg">
                <div class="w-14 text-center flex-shrink-0">
                    <p class="text-lg font-bold
                        {{ $queue->type == 'Emergency' ? 'text-red-600' : 'text-orange-600' }}">
                        {{ $queue->queue_number }}
                    </p>
                    @if($queue->type == 'Emergency')
                    <span class="text-xs bg-red-100 text-red-600 px-1 rounded">🚨</span>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-sm truncate">{{ $queue->patient->full_name }}</p>
                    <p class="text-xs text-gray-400">
                        {{ $queue->patient->patient_id }} ·
                        {{ $queue->type }} ·
                        @php
                            $waitingTime = null;
                            if (method_exists($queue, 'getWaitingTime')) {
                                $waitingTime = $queue->getWaitingTime();
                            } elseif (isset($queue->waiting_time)) {
                                $waitingTime = $queue->waiting_time;
                            } elseif (isset($queue->created_at)) {
                                $waitingTime = now()->diffInMinutes($queue->created_at);
                            }
                        @endphp
                        <span class="text-orange-500">{{ $waitingTime ?? '0' }} min waiting</span>
                    </p>
                </div>
                @php
                    $qColors = ['Waiting'=>'bg-yellow-100 text-yellow-700','Called'=>'bg-blue-100 text-blue-700','In Consultation'=>'bg-purple-100 text-purple-700'];
                @endphp
                <span class="px-2 py-0.5 rounded-full text-xs {{ $qColors[$queue->status] ?? 'bg-gray-100 text-gray-600' }} flex-shrink-0">
                    {{ $queue->status }}
                </span>
                <a href="{{ route('vitals.create-by-patient', ['patient_id' => $queue->patient_id]) }}"
                   class="flex-shrink-0 text-xs px-3 py-1.5 rounded-lg flex items-center gap-1 bg-pink-600 text-white hover:bg-pink-700">
                    <i class="fas fa-heartbeat"></i> Record
                </a>
            </div>
            @empty
            <p class="text-center text-gray-400 py-6 text-sm">No walk-in patients in queue</p>
            @endforelse
        </div>

        <!-- Section 3: Inpatient -->
        <div class="bg-white rounded-xl shadow-sm p-6 lg:col-span-2">
            <h3 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
                <i class="fas fa-bed text-red-600"></i>
                Inpatient — Daily Vitals
                <span class="text-xs text-gray-400 font-normal">(Hospitalized Patients)</span>
            </h3>
            @php
                $inpatients = \App\Models\Patient::where('patient_type', 'Inpatient')
                    ->where('status', 'Active')
                    ->whereNull('discharge_date')
                    ->orWhere(function($q) {
                        $q->where('patient_type', 'Inpatient')
                          ->where('discharge_date', '>=', today());
                    })
                    ->get();
            @endphp
            @if($inpatients->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($inpatients as $patient)
                @php
                    $todayVital = \App\Models\Vital::where('patient_id', $patient->id)
                        ->whereDate('created_at', today())
                        ->first();
                @endphp
                <div class="border rounded-xl p-4 {{ $todayVital ? 'border-green-200 bg-green-50' : 'border-red-200 bg-red-50' }}">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <p class="font-semibold text-sm">{{ $patient->full_name }}</p>
                            <p class="text-xs text-gray-500">{{ $patient->patient_id }}</p>
                        </div>
                        @if($todayVital)
                        <span class="bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded-full">
                            ✓ Done
                        </span>
                        @else
                        <span class="bg-red-100 text-red-700 text-xs px-2 py-0.5 rounded-full">
                            Pending
                        </span>
                        @endif
                    </div>
                    <div class="flex items-center gap-2 text-xs text-gray-500 mb-3">
                        <i class="fas fa-hospital"></i>
                        {{ $patient->ward ?? 'No Ward' }} · Bed {{ $patient->bed_number ?? '-' }}
                    </div>
                    @if($todayVital)
                    <div class="grid grid-cols-2 gap-1 text-xs mb-3">
                        <span class="text-gray-500">BP:</span>
                        <span class="font-semibold">{{ $todayVital->blood_pressure_systolic }}/{{ $todayVital->blood_pressure_diastolic }}</span>
                        <span class="text-gray-500">Temp:</span>
                        <span class="font-semibold {{ $todayVital->temperature > 37.5 ? 'text-red-600' : '' }}">
                            {{ $todayVital->temperature }}°C
                        </span>
                        <span class="text-gray-500">HR:</span>
                        <span class="font-semibold">{{ $todayVital->heart_rate }} bpm</span>
                        <span class="text-gray-500">SpO2:</span>
                        <span class="font-semibold">{{ $todayVital->oxygen_saturation }}%</span>
                    </div>
                    @endif
                    <a href="{{ route('vitals.create-by-patient', ['patient_id' => $patient->id]) }}"
                       class="w-full text-center block text-xs py-1.5 rounded-lg
                           {{ $todayVital ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-pink-600 text-white hover:bg-pink-700' }}">
                        <i class="fas fa-heartbeat"></i>
                        {{ $todayVital ? 'Update Vitals' : 'Record Vitals' }}
                    </a>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-center text-gray-400 py-6 text-sm">No inpatients currently admitted</p>
            @endif
        </div>

    </div>
</div>
@endsection