<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Record Vitals - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6 max-w-3xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">
            <i class="fas fa-heartbeat text-red-500"></i> Record Patient Vitals
        </h2>
        <a href="{{ route('appointments.index') }}"
           class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 text-sm">
            ← Back
        </a>
    </div>

    <!-- Patient Info Card -->
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="fas fa-user text-blue-600"></i>
            </div>
            <div class="flex-1">
                <p class="font-bold text-gray-800">{{ $appointment->patient->full_name }}</p>
                <p class="text-sm text-gray-500">
                    {{ $appointment->patient->patient_id }} ·
                    {{ $appointment->patient->gender }} ·
                    {{ $appointment->patient->blood_type ?? 'Blood type N/A' }}
                </p>
            </div>
            <div class="text-right">
                <p class="text-sm font-semibold text-gray-700">Dr. {{ $appointment->doctor->name }}</p>
                <p class="text-xs text-gray-400">
                    {{ $appointment->appointment_date }} {{ $appointment->appointment_time }}
                </p>
            </div>
        </div>
    </div>

    @if($existingVital)
    <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
        <i class="fas fa-exclamation-triangle"></i>
        Vitals already recorded for this appointment. Submitting will update the existing record.
    </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('vitals.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="patient_id" value="{{ $appointment->patient_id }}">
        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">

        <!-- Vitals Grid -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4">📊 Vital Signs</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Blood Pressure -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-tint text-red-500"></i> Blood Pressure (mmHg)
                    </label>
                    <div class="flex gap-2 items-center">
                        <input type="number" name="blood_pressure_systolic"
                               value="{{ old('blood_pressure_systolic', $existingVital?->blood_pressure_systolic) }}"
                               placeholder="Systolic" step="0.1" min="0"
                               class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <span class="text-gray-400 font-bold">/</span>
                        <input type="number" name="blood_pressure_diastolic"
                               value="{{ old('blood_pressure_diastolic', $existingVital?->blood_pressure_diastolic) }}"
                               placeholder="Diastolic" step="0.1" min="0"
                               class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Normal: 120/80 mmHg</p>
                </div>

                <!-- Temperature -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-thermometer-half text-orange-500"></i> Temperature (°C)
                    </label>
                    <input type="number" name="temperature"
                           value="{{ old('temperature', $existingVital?->temperature) }}"
                           placeholder="e.g. 37.5" step="0.1" min="30" max="45"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <p class="text-xs text-gray-400 mt-1">Normal: 36.1 - 37.2 °C</p>
                </div>

                <!-- Heart Rate -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-heartbeat text-red-500"></i> Heart Rate (bpm)
                    </label>
                    <input type="number" name="heart_rate"
                           value="{{ old('heart_rate', $existingVital?->heart_rate) }}"
                           placeholder="e.g. 80" min="0" max="300"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <p class="text-xs text-gray-400 mt-1">Normal: 60 - 100 bpm</p>
                </div>

                <!-- Oxygen Saturation -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-lungs text-blue-500"></i> Oxygen Saturation (%)
                    </label>
                    <input type="number" name="oxygen_saturation"
                           value="{{ old('oxygen_saturation', $existingVital?->oxygen_saturation) }}"
                           placeholder="e.g. 98" min="0" max="100"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <p class="text-xs text-gray-400 mt-1">Normal: 95 - 100%</p>
                </div>

                <!-- Weight -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-weight text-purple-500"></i> Weight (kg)
                    </label>
                    <input type="number" name="weight" id="weight"
                           value="{{ old('weight', $existingVital?->weight) }}"
                           placeholder="e.g. 65.5" step="0.01" min="0"
                           onchange="calculateBMI()"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                <!-- Height -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <i class="fas fa-ruler-vertical text-green-500"></i> Height (cm)
                    </label>
                    <input type="number" name="height" id="height"
                           value="{{ old('height', $existingVital?->height) }}"
                           placeholder="e.g. 170" step="0.01" min="0"
                           onchange="calculateBMI()"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

            </div>

            <!-- BMI Display -->
            <div class="mt-4 p-3 bg-gray-50 rounded-lg flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">BMI (Auto-calculated)</p>
                    <p class="text-2xl font-bold text-gray-800" id="bmi-display">
                        {{ $existingVital?->bmi ?? '-' }}
                    </p>
                </div>
                <p class="text-sm" id="bmi-status">
                    @if($existingVital?->bmi)
                        @php $bmiStatus = $existingVital->getBMIStatus(); @endphp
                        <span class="{{ $bmiStatus['color'] ?? '' }}">{{ $bmiStatus['label'] ?? '' }}</span>
                    @endif
                </p>
            </div>

            <!-- Notes -->
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                <textarea name="notes" rows="2" placeholder="Additional observations..."
                          class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">{{ old('notes', $existingVital?->notes) }}</textarea>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit"
                    class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 flex items-center gap-2">
                <i class="fas fa-check"></i> Save & Mark Ready for Doctor
            </button>
            <a href="{{ route('appointments.index') }}"
               class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
function calculateBMI() {
    const weight = parseFloat(document.getElementById('weight').value);
    const height = parseFloat(document.getElementById('height').value);

    if (weight && height && height > 0) {
        const heightM = height / 100;
        const bmi = (weight / (heightM * heightM)).toFixed(1);
        document.getElementById('bmi-display').textContent = bmi;

        let status = '';
        let color = '';
        if (bmi < 18.5) { status = 'Underweight'; color = 'text-blue-600'; }
        else if (bmi < 25) { status = 'Normal'; color = 'text-green-600'; }
        else if (bmi < 30) { status = 'Overweight'; color = 'text-yellow-600'; }
        else { status = 'Obese'; color = 'text-red-600'; }

        document.getElementById('bmi-status').innerHTML = `<span class="${color} font-semibold">${status}</span>`;
    } else {
        document.getElementById('bmi-display').textContent = '-';
        document.getElementById('bmi-status').textContent = '';
    }
}
</script>
</body>
</html>