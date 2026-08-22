<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Medical Record - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">

@include('layouts.navbar')

<div class="p-6 max-w-3xl mx-auto">
    <h2 class="text-2xl font-bold text-gray-700 mb-6">Create Medical Record</h2>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('medical-records.store') }}" class="bg-white rounded-lg shadow p-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Patient -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Patient *</label>
                <select name="patient_id" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                    <option value="">-- Select Patient --</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}"
                            {{ old('patient_id', $selectedPatient?->id) == $patient->id ? 'selected' : '' }}>
                            {{ $patient->patient_id }} — {{ $patient->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Visit Date -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Visit Date *</label>
                <input type="date" name="visit_date" value="{{ old('visit_date', date('Y-m-d')) }}"
                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                <select name="status" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                    @foreach(['Active', 'Resolved', 'Follow-up'] as $s)
                        <option value="{{ $s }}" {{ old('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Symptoms -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Symptoms *</label>
                <textarea name="symptoms" rows="3"
                          placeholder="Describe patient symptoms..."
                          class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>{{ old('symptoms') }}</textarea>
            </div>

            <!-- Diagnosis -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Diagnosis *</label>
                <textarea name="diagnosis" rows="3"
                          placeholder="Enter diagnosis..."
                          class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>{{ old('diagnosis') }}</textarea>
            </div>

            <!-- Treatment Plan -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Treatment Plan</label>
                <textarea name="treatment_plan" rows="3"
                          placeholder="Enter treatment plan..."
                          class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">{{ old('treatment_plan') }}</textarea>
            </div>

            <!-- Doctor Notes -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Doctor Notes</label>
                <textarea name="doctor_notes" rows="3"
                          placeholder="Additional notes..."
                          class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">{{ old('doctor_notes') }}</textarea>
            </div>

        </div>

<div class="mt-6 flex gap-3 flex-wrap">
    @if(auth()->user()->hasRole('Doctor') || auth()->user()->hasRole('Admin'))
    <button type="submit" name="action" value="with_prescription"
            class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 flex items-center gap-2">
        <i class="fas fa-save"></i> Save & Add Prescription
    </button>
    @endif
    <button type="submit" name="action" value="without_prescription"
            class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 flex items-center gap-2">
        <i class="fas fa-check"></i> Save Only
    </button>
    <a href="{{ route('medical-records.index') }}"
       class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">
        Cancel
    </a>
</div>
    </form>
</div>
</body>
</html>