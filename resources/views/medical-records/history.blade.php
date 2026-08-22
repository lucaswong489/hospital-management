<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient History - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">

@include('layouts.navbar')

<div class="p-6 max-w-3xl mx-auto">

    <!-- Patient Info Card -->
    <div class="bg-white rounded-lg shadow p-6 mb-6 flex items-center gap-4">
        <div class="bg-blue-100 text-blue-700 text-2xl font-bold px-6 py-4 rounded-lg">
            {{ $patient->patient_id }}
        </div>
        <div>
            <h2 class="text-2xl font-bold">{{ $patient->full_name }}</h2>
            <p class="text-gray-500">{{ $patient->gender }} · {{ $patient->blood_type ?? 'N/A' }} · {{ $patient->phone }}</p>
        </div>
        <div class="ml-auto">
            <a href="{{ route('medical-records.create', ['patient_id' => $patient->id]) }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm">
                + Add Record
            </a>
        </div>
    </div>

    <h3 class="text-lg font-bold text-gray-700 mb-4">📋 Medical History Timeline</h3>

    @forelse($records as $record)
    <div class="flex gap-4 mb-4">
        <!-- Timeline dot -->
        <div class="flex flex-col items-center">
            <div class="w-3 h-3 rounded-full bg-blue-500 mt-2"></div>
            @if(!$loop->last)
                <div class="w-0.5 bg-gray-300 flex-1 my-1"></div>
            @endif
        </div>

        <!-- Record Card -->
        <div class="bg-white rounded-lg shadow p-4 flex-1 mb-2">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm text-gray-500">{{ $record->visit_date }}</p>
                    <p class="font-bold text-gray-800 mt-1">{{ $record->diagnosis }}</p>
                    <p class="text-sm text-gray-600 mt-1">{{ Str::limit($record->symptoms, 80) }}</p>
                    <p class="text-xs text-gray-400 mt-2">By {{ $record->doctor->name }}</p>
                </div>
                <div class="flex flex-col items-end gap-2">
                    @php
                        $colors = [
                            'Active'    => 'bg-green-100 text-green-700',
                            'Resolved'  => 'bg-blue-100 text-blue-700',
                            'Follow-up' => 'bg-yellow-100 text-yellow-700',
                        ];
                    @endphp
                    <span class="px-2 py-1 rounded-full text-xs {{ $colors[$record->status] }}">
                        {{ $record->status }}
                    </span>
                    <a href="{{ route('medical-records.show', $record) }}"
                       class="text-blue-600 text-xs hover:underline">View Detail →</a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-lg shadow p-8 text-center text-gray-400">
        No medical records found for this patient.
    </div>
    @endforelse

</div>
</body>
</html>