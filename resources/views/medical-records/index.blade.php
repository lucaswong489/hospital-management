<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Medical Records - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">

@include('layouts.navbar')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">🏥 Medical Records (EMR)</h2>
        @can('create medical_records')
        <a href="{{ route('medical-records.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + New Medical Record
        </a>
        @endcan
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('medical-records.index') }}" class="mb-4 flex gap-2">
        <input type="text" name="search" value="{{ $search }}"
               placeholder="Search patient name or ID..."
               class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg">Search</button>
        <a href="{{ route('medical-records.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded-lg">Clear</a>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-blue-700 text-white">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Patient</th>
                    <th class="px-4 py-3">Doctor</th>
                    <th class="px-4 py-3">Visit Date</th>
                    <th class="px-4 py-3">Diagnosis</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($records as $record)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3">
                        <p class="font-semibold">{{ $record->patient->full_name }}</p>
                        <p class="text-xs text-blue-600">{{ $record->patient->patient_id }}</p>
                    </td>
                    <td class="px-4 py-3">{{ $record->doctor->name }}</td>
                    <td class="px-4 py-3">{{ $record->visit_date }}</td>
                    <td class="px-4 py-3">{{ Str::limit($record->diagnosis, 40) }}</td>
                    <td class="px-4 py-3">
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
                    </td>
                    <td class="px-4 py-3 flex gap-2">
                        <a href="{{ route('medical-records.show', $record) }}"
                           class="bg-blue-100 text-blue-700 px-3 py-1 rounded text-xs hover:bg-blue-200">View</a>
                        @can('edit medical_records')
                        <a href="{{ route('medical-records.edit', $record) }}"
                           class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded text-xs hover:bg-yellow-200">Edit</a>
                        @endcan
                        <a href="{{ route('medical-records.history', $record->patient_id) }}"
                           class="bg-purple-100 text-purple-700 px-3 py-1 rounded text-xs hover:bg-purple-200">History</a>

                        @can('create medical_records')
                        <a href="{{ route('prescriptions.create', ['medical_record_id' => $record->id]) }}"
                        class="bg-green-100 text-green-700 px-3 py-1 rounded text-xs hover:bg-green-200 flex items-center gap-1">
                        <i class="fas fa-prescription text-xs"></i>Rx
                     </a>
                    @endcan

                        @can('delete medical_records')
                        <form method="POST" action="{{ route('medical-records.destroy', $record) }}"
                              onsubmit="return confirm('Delete this record?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-100 text-red-700 px-3 py-1 rounded text-xs hover:bg-red-200">Delete</button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-400">No medical records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $records->links() }}</div>
</div>

</body>
</html>