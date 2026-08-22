<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Prescription Details - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6 max-w-3xl mx-auto">

    <!-- ✅ 顶部按钮区域 -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">
            <i class="fas fa-prescription text-green-600"></i> Prescription #{{ $prescription->id }}
        </h2>

        <div class="flex items-center gap-2">
            <!-- Back Button -->
            <a href="{{ route('medical-records.show', $prescription->medical_record_id) }}"
               class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 text-sm">
                ← Back to Medical Record
            </a>

            <!-- ✅ Dispense Button -->
            @if(auth()->user()->hasRole('Pharmacist') || auth()->user()->hasRole('Admin'))
                @if($prescription->status !== 'Completed')
                    <form method="POST" action="{{ route('prescriptions.dispense', $prescription) }}"
                          onsubmit="return confirm('Dispense all medicines and update stock?')">
                        @csrf
                        <button class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 text-sm flex items-center gap-2">
                            <i class="fas fa-pills"></i> Dispense Medicines
                        </button>
                    </form>
                @else
                    <span class="bg-green-100 text-green-700 px-4 py-2 rounded-lg text-sm flex items-center gap-2">
                        <i class="fas fa-check-circle"></i> Dispensed
                    </span>
                @endif
            @endif
        </div>
    </div>

    <!-- Header Info -->
    <div class="bg-white rounded-lg shadow p-6 mb-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div>
                <p class="text-xs text-gray-500">Patient</p>
                <p class="font-bold">{{ $prescription->medicalRecord->patient->full_name }}</p>
                <p class="text-xs text-blue-600">{{ $prescription->medicalRecord->patient->patient_id }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500">Doctor</p>
                <p class="font-semibold">{{ $prescription->doctor->name }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500">Date</p>
                <p class="font-semibold">{{ $prescription->prescribed_date }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500">Status</p>
                <span class="px-2 py-1 rounded-full text-xs
                    {{ $prescription->status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                    {{ $prescription->status }}
                </span>
            </div>
        </div>

        @if($prescription->notes)
        <div class="mt-4 pt-4 border-t">
            <p class="text-xs text-gray-500">Notes</p>
            <p class="text-gray-700">{{ $prescription->notes }}</p>
        </div>
        @endif
    </div>

    <!-- Medicines Table -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="font-semibold text-gray-700 mb-4">💊 Prescribed Medicines</h3>

        <table class="w-full text-sm">
            <!-- ✅ Updated Header -->
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left">#</th>
                    <th class="px-4 py-2 text-left">Medicine</th>
                    <th class="px-4 py-2 text-left">Qty</th>
                    <th class="px-4 py-2 text-left">Dosage</th>
                    <th class="px-4 py-2 text-left">Frequency</th>
                    <th class="px-4 py-2 text-left">Duration</th>
                    <th class="px-4 py-2 text-left">Instructions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @foreach($prescription->items as $index => $item)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $index + 1 }}</td>

                    <td class="px-4 py-3">
                        <p class="font-semibold">{{ $item->medicine->name }}</p>
                        <p class="text-xs text-gray-400">{{ $item->medicine->medicine_code }}</p>
                    </td>

                    <!-- ✅ Quantity -->
                    <td class="px-4 py-3 font-semibold text-blue-600">
                        {{ $item->quantity }}
                    </td>

                    <td class="px-4 py-3">{{ $item->dosage }}</td>
                    <td class="px-4 py-3">{{ $item->frequency }}</td>
                    <td class="px-4 py-3">{{ $item->duration }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $item->instructions ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</body>
</html>