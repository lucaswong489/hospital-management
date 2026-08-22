<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Medical Record - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">

@include('layouts.navbar')

<div class="p-6 max-w-3xl mx-auto">
    <h2 class="text-2xl font-bold text-gray-700 mb-6">Edit Medical Record</h2>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('medical-records.update', $medicalRecord) }}" class="bg-white rounded-lg shadow p-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Patient *</label>
                <select name="patient_id" class="w-full border rounded-lg px-3 py-2" required>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ old('patient_id', $medicalRecord->patient_id) == $patient->id ? 'selected' : '' }}>
                            {{ $patient->patient_id }} — {{ $patient->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Visit Date *</label>
                <input type="date" name="visit_date"
                       value="{{ old('visit_date', $medicalRecord->visit_date) }}"
                       class="w-full border rounded-lg px-3 py-2" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                <select name="status" class="w-full border rounded-lg px-3 py-2" required>
                    @foreach(['Active', 'Resolved', 'Follow-up'] as $s)
                        <option value="{{ $s }}" {{ old('status', $medicalRecord->status) == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Symptoms *</label>
                <textarea name="symptoms" rows="3" class="w-full border rounded-lg px-3 py-2" required>{{ old('symptoms', $medicalRecord->symptoms) }}</textarea>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Diagnosis *</label>
                <textarea name="diagnosis" rows="3" class="w-full border rounded-lg px-3 py-2" required>{{ old('diagnosis', $medicalRecord->diagnosis) }}</textarea>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Treatment Plan</label>
                <textarea name="treatment_plan" rows="3" class="w-full border rounded-lg px-3 py-2">{{ old('treatment_plan', $medicalRecord->treatment_plan) }}</textarea>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Doctor Notes</label>
                <textarea name="doctor_notes" rows="3" class="w-full border rounded-lg px-3 py-2">{{ old('doctor_notes', $medicalRecord->doctor_notes) }}</textarea>
            </div>

        </div>

        <!-- ✅ UPDATED BUTTON SECTION -->
        <div class="mt-6 flex gap-3 flex-wrap">

            <button type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 flex items-center gap-2">
                <i class="fas fa-save"></i> Update Record
            </button>

            @can('create medical_records')
            <a href="{{ route('prescriptions.create', ['medical_record_id' => $medicalRecord->id]) }}"
               class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 flex items-center gap-2">
                <i class="fas fa-prescription"></i> Add Prescription
            </a>
            @endcan

            @if($medicalRecord->prescriptions->count() > 0)
            <a href="{{ route('medical-records.show', $medicalRecord) }}"
               class="bg-purple-100 text-purple-700 px-6 py-2 rounded-lg hover:bg-purple-200 flex items-center gap-2">
                <i class="fas fa-eye"></i> View {{ $medicalRecord->prescriptions->count() }} Prescription(s)
            </a>
            @endif

            <a href="{{ route('medical-records.index') }}"
               class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">
                Cancel
            </a>

        </div>

    </form>
</div>
</body>
</html>