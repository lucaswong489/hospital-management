<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Prescriptions - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">
            <i class="fas fa-prescription text-green-600"></i> All Prescriptions
        </h2>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-blue-700 text-white">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Patient</th>
                    <th class="px-4 py-3">Doctor</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Medicines</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @forelse($prescriptions as $prescription)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $loop->iteration }}</td>

                    <td class="px-4 py-3">
                        <p class="font-semibold">{{ $prescription->medicalRecord->patient->full_name }}</p>
                        <p class="text-xs text-blue-600">{{ $prescription->medicalRecord->patient->patient_id }}</p>
                    </td>

                    <td class="px-4 py-3">{{ $prescription->doctor->name }}</td>
                    <td class="px-4 py-3">{{ $prescription->prescribed_date }}</td>
                    <td class="px-4 py-3">{{ $prescription->items->count() }} item(s)</td>

                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs
                            {{ $prescription->status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                            {{ $prescription->status }}
                        </span>
                    </td>

                    <!-- ✅ Actions（已整合 Dispense） -->
                    <td class="px-4 py-3 flex gap-2 items-center flex-wrap">

                        <!-- View -->
                        <a href="{{ route('prescriptions.show', $prescription) }}"
                           class="bg-blue-100 text-blue-700 px-3 py-1 rounded text-xs hover:bg-blue-200">
                            View
                        </a>

                        <!-- ✅ Dispense -->
                        @if(auth()->user()->hasRole('Pharmacist') || auth()->user()->hasRole('Admin'))
                            @if($prescription->status !== 'Completed')
                                <form method="POST" action="{{ route('prescriptions.dispense', $prescription) }}"
                                      onsubmit="return confirm('Dispense medicines for Prescription #{{ $prescription->id }}?')">
                                    @csrf
                                    <button class="bg-green-100 text-green-700 px-3 py-1 rounded text-xs hover:bg-green-200 flex items-center gap-1">
                                        <i class="fas fa-pills"></i> Dispense
                                    </button>
                                </form>
                            @else
                                <span class="bg-gray-100 text-gray-500 px-3 py-1 rounded text-xs flex items-center gap-1">
                                    <i class="fas fa-check"></i> Dispensed
                                </span>
                            @endif
                        @endif

                        <!-- EMR -->
                        <a href="{{ route('medical-records.show', $prescription->medical_record_id) }}"
                           class="bg-gray-100 text-gray-700 px-3 py-1 rounded text-xs hover:bg-gray-200">
                            EMR
                        </a>

                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-400">
                        No prescriptions found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $prescriptions->links() }}
    </div>
</div>
</body>
</html>