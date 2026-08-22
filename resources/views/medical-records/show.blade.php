<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Medical Record - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6 max-w-4xl mx-auto">

    <!-- ✅ UPDATED HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">Medical Record Details</h2>
        <div class="flex gap-2 flex-wrap">
            @can('create medical_records')
            <a href="{{ route('prescriptions.create', ['medical_record_id' => $medicalRecord->id]) }}"
               class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 text-sm flex items-center gap-2">
                <i class="fas fa-prescription"></i>
                {{ $medicalRecord->prescriptions->count() > 0 ? '+ Add More Prescription' : '+ Add Prescription' }}
            </a>
            @endcan

            @can('edit medical_records')
            <a href="{{ route('medical-records.edit', $medicalRecord) }}"
               class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 text-sm flex items-center gap-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            @endcan

            <a href="{{ route('medical-records.index') }}"
               class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 text-sm flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Medical Record Card -->
    <div class="bg-white rounded-lg shadow p-6 space-y-6 mb-6">
        <div class="border-b pb-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Patient</p>
                    <p class="font-bold text-lg">{{ $medicalRecord->patient->full_name }}</p>
                    <p class="text-blue-600 text-sm">{{ $medicalRecord->patient->patient_id }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Doctor</p>
                    <p class="font-semibold">{{ $medicalRecord->doctor->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Visit Date</p>
                    <p class="font-semibold">{{ $medicalRecord->visit_date }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Status</p>
                    @php
                        $colors = [
                            'Active'    => 'bg-green-100 text-green-700',
                            'Resolved'  => 'bg-blue-100 text-blue-700',
                            'Follow-up' => 'bg-yellow-100 text-yellow-700',
                        ];
                    @endphp
                    <span class="px-2 py-1 rounded-full text-xs {{ $colors[$medicalRecord->status] }}">
                        {{ $medicalRecord->status }}
                    </span>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Symptoms</p>
                <p class="mt-1 text-gray-800 bg-gray-50 p-3 rounded">{{ $medicalRecord->symptoms }}</p>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Diagnosis</p>
                <p class="mt-1 text-gray-800 bg-gray-50 p-3 rounded">{{ $medicalRecord->diagnosis }}</p>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Treatment Plan</p>
                <p class="mt-1 text-gray-800 bg-gray-50 p-3 rounded">{{ $medicalRecord->treatment_plan ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Doctor Notes</p>
                <p class="mt-1 text-gray-800 bg-gray-50 p-3 rounded">{{ $medicalRecord->doctor_notes ?? '-' }}</p>
            </div>
        </div>
    </div>

    <!-- Prescriptions Section -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2">
                <i class="fas fa-prescription text-green-600"></i> Prescriptions
            </h3>
            @can('create medical_records')
            <a href="{{ route('prescriptions.create', ['medical_record_id' => $medicalRecord->id]) }}"
               class="bg-green-100 text-green-700 px-3 py-1 rounded-lg text-sm hover:bg-green-200">
                + Add Prescription
            </a>
            @endcan
        </div>

        @forelse($medicalRecord->prescriptions as $prescription)
        <div class="border rounded-lg p-4 mb-3 hover:bg-gray-50">
            <div class="flex justify-between items-start">
                <div>
                    <p class="font-semibold text-sm">
                        Prescription #{{ $prescription->id }}
                        <span class="ml-2 px-2 py-0.5 rounded-full text-xs
                            {{ $prescription->status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                            {{ $prescription->status }}
                        </span>
                    </p>
                    <p class="text-xs text-gray-400 mt-1">
                        Date: {{ $prescription->prescribed_date }} ·
                        {{ $prescription->items->count() }} medicine(s)
                    </p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('prescriptions.show', $prescription) }}"
                       class="bg-blue-100 text-blue-700 px-3 py-1 rounded text-xs hover:bg-blue-200">View</a>
                    @can('delete medical_records')
                    <form method="POST" action="{{ route('prescriptions.destroy', $prescription) }}"
                          onsubmit="return confirm('Delete this prescription?')">
                        @csrf @method('DELETE')
                        <button class="bg-red-100 text-red-700 px-3 py-1 rounded text-xs hover:bg-red-200">Delete</button>
                    </form>
                    @endcan
                </div>
            </div>

            <!-- Medicine List Preview -->
            <div class="mt-2 flex flex-wrap gap-2">
                @foreach($prescription->items as $item)
                <span class="bg-blue-50 text-blue-700 px-2 py-0.5 rounded text-xs">
                    {{ $item->medicine->name }} — {{ $item->dosage }}
                </span>
                @endforeach
            </div>
        </div>
        @empty
        <p class="text-gray-400 text-center py-4 text-sm">No prescriptions yet.</p>
        @endforelse
    </div>
    <!-- Lab Tests Section -->
<div class="bg-white rounded-lg shadow p-6 mt-4">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2">
            <i class="fas fa-flask text-blue-600"></i> Lab Tests
        </h3>
        @can('create medical_records')
        <a href="{{ route('lab-tests.create', ['medical_record_id' => $medicalRecord->id, 'patient_id' => $medicalRecord->patient_id]) }}"
           class="bg-blue-100 text-blue-700 px-3 py-1 rounded-lg text-sm hover:bg-blue-200">
            + Request Lab Test
        </a>
        @endcan
    </div>

    @forelse($medicalRecord->labTests as $test)
    <div class="flex items-center justify-between p-3 border-b last:border-0 hover:bg-gray-50">
        <div>
            <p class="font-semibold text-sm">{{ $test->test_name }}</p>
            <p class="text-xs text-gray-400">
                {{ $test->test_type }} · {{ $test->requested_date }}
            </p>
        </div>
        <div class="flex items-center gap-2">
            @php
                $statusColors = ['Pending'=>'bg-yellow-100 text-yellow-700','Processing'=>'bg-blue-100 text-blue-700','Completed'=>'bg-green-100 text-green-700','Cancelled'=>'bg-red-100 text-red-700'];
            @endphp
            <span class="px-2 py-0.5 rounded-full text-xs {{ $statusColors[$test->status] }}">
                {{ $test->status }}
            </span>
            <a href="{{ route('lab-tests.show', $test) }}"
               class="text-blue-600 text-xs hover:underline">View →</a>
        </div>
    </div>
    @empty
    <p class="text-center text-gray-400 py-4 text-sm">No lab tests requested.</p>
    @endforelse
</div>

</div>
</body>
</html>