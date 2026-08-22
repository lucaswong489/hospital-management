<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Vitals - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6 max-w-3xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">
            <i class="fas fa-heartbeat text-red-500"></i> Patient Vitals
        </h2>
        <div class="flex gap-2">
            <a href="{{ route('medical-records.create', ['patient_id' => $appointment->patient_id]) }}"
               class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 text-sm flex items-center gap-2">
                <i class="fas fa-file-medical"></i> Start Consultation
            </a>
            <a href="{{ route('appointments.index') }}"
               class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 text-sm">
                ← Back
            </a>
        </div>
    </div>

    <!-- Patient Info -->
    <div class="bg-white rounded-xl shadow-sm p-4 mb-4 flex items-center gap-4">
        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
            <i class="fas fa-user text-blue-600"></i>
        </div>
        <div class="flex-1">
            <p class="font-bold text-gray-800">{{ $appointment->patient->full_name }}</p>
            <p class="text-sm text-gray-500">
                {{ $appointment->patient->patient_id }} ·
                {{ $appointment->patient->gender }} ·
                DOB: {{ $appointment->patient->date_of_birth }}
            </p>
        </div>
        <div>
            <p class="text-xs text-gray-400">Appointment</p>
            <p class="text-sm font-semibold">{{ $appointment->appointment_date }} {{ $appointment->appointment_time }}</p>
            <p class="text-xs text-gray-400">{{ $appointment->purpose ?? 'General Checkup' }}</p>
        </div>
    </div>

    @if($vital)
    <!-- Vitals Cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-4">

        <!-- Blood Pressure -->
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center gap-2 mb-2">
                <i class="fas fa-tint text-red-500"></i>
                <p class="text-xs text-gray-500 font-medium">Blood Pressure</p>
            </div>
            <p class="text-2xl font-bold text-gray-800">
                {{ $vital->blood_pressure_systolic ?? '-' }}/{{ $vital->blood_pressure_diastolic ?? '-' }}
            </p>
            <p class="text-xs text-gray-400">mmHg</p>
            @if($vital->blood_pressure_systolic)
                @php $bpStatus = $vital->getBPStatus(); @endphp
                <span class="text-xs {{ $bpStatus['color'] ?? '' }} font-semibold">{{ $bpStatus['label'] ?? '' }}</span>
            @endif
        </div>

        <!-- Temperature -->
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center gap-2 mb-2">
                <i class="fas fa-thermometer-half text-orange-500"></i>
                <p class="text-xs text-gray-500 font-medium">Temperature</p>
            </div>
            <p class="text-2xl font-bold text-gray-800">{{ $vital->temperature ?? '-' }}</p>
            <p class="text-xs text-gray-400">°C</p>
            @if($vital->temperature)
                <span class="text-xs {{ $vital->temperature > 37.5 ? 'text-red-600' : 'text-green-600' }} font-semibold">
                    {{ $vital->temperature > 37.5 ? 'Fever' : 'Normal' }}
                </span>
            @endif
        </div>

        <!-- Heart Rate -->
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center gap-2 mb-2">
                <i class="fas fa-heartbeat text-red-500"></i>
                <p class="text-xs text-gray-500 font-medium">Heart Rate</p>
            </div>
            <p class="text-2xl font-bold text-gray-800">{{ $vital->heart_rate ?? '-' }}</p>
            <p class="text-xs text-gray-400">bpm</p>
            @if($vital->heart_rate)
                <span class="text-xs {{ ($vital->heart_rate < 60 || $vital->heart_rate > 100) ? 'text-yellow-600' : 'text-green-600' }} font-semibold">
                    {{ ($vital->heart_rate < 60 || $vital->heart_rate > 100) ? 'Abnormal' : 'Normal' }}
                </span>
            @endif
        </div>

        <!-- Oxygen Saturation -->
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center gap-2 mb-2">
                <i class="fas fa-lungs text-blue-500"></i>
                <p class="text-xs text-gray-500 font-medium">SpO2</p>
            </div>
            <p class="text-2xl font-bold text-gray-800">{{ $vital->oxygen_saturation ?? '-' }}</p>
            <p class="text-xs text-gray-400">%</p>
            @if($vital->oxygen_saturation)
                <span class="text-xs {{ $vital->oxygen_saturation < 95 ? 'text-red-600' : 'text-green-600' }} font-semibold">
                    {{ $vital->oxygen_saturation < 95 ? 'Low' : 'Normal' }}
                </span>
            @endif
        </div>

        <!-- Weight & Height -->
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center gap-2 mb-2">
                <i class="fas fa-weight text-purple-500"></i>
                <p class="text-xs text-gray-500 font-medium">Weight / Height</p>
            </div>
            <p class="text-lg font-bold text-gray-800">
                {{ $vital->weight ?? '-' }} kg
            </p>
            <p class="text-sm text-gray-600">{{ $vital->height ?? '-' }} cm</p>
        </div>

        <!-- BMI -->
        <div class="bg-white rounded-xl shadow-sm p-4">
            <div class="flex items-center gap-2 mb-2">
                <i class="fas fa-calculator text-green-500"></i>
                <p class="text-xs text-gray-500 font-medium">BMI</p>
            </div>
            <p class="text-2xl font-bold text-gray-800">{{ $vital->bmi ?? '-' }}</p>
            @if($vital->bmi)
                @php $bmiStatus = $vital->getBMIStatus(); @endphp
                <span class="text-xs {{ $bmiStatus['color'] ?? '' }} font-semibold">
                    {{ $bmiStatus['label'] ?? '' }}
                </span>
            @endif
        </div>

    </div>

    <!-- Recorded Info -->
    <div class="bg-white rounded-xl shadow-sm p-4">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-xs text-gray-400">Recorded by</p>
                <p class="font-semibold text-sm">{{ $vital->recordedBy->name }}</p>
                <p class="text-xs text-gray-400">{{ $vital->created_at->format('d/m/Y H:i') }}</p>
            </div>
            @if($vital->notes)
            <div class="flex-1 ml-6">
                <p class="text-xs text-gray-400">Notes</p>
                <p class="text-sm text-gray-700">{{ $vital->notes }}</p>
            </div>
            @endif
            <span class="px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-700">
                <i class="fas fa-check-circle"></i> {{ $vital->status }}
            </span>
        </div>
    </div>

    @else
    <!-- No Vitals Yet -->
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-8 text-center">
        <i class="fas fa-exclamation-triangle text-yellow-500 text-4xl mb-3"></i>
        <p class="font-semibold text-yellow-700">Vitals not recorded yet</p>
        <p class="text-sm text-yellow-600 mt-1">Nurse has not recorded vitals for this patient.</p>
    </div>
    @endif

</div>
</body>
</html>