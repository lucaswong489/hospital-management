<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab Tests - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">
            <i class="fas fa-flask text-blue-600"></i> Lab Tests
        </h2>
        @can('create medical_records')
        <a href="{{ route('lab-tests.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 flex items-center gap-2">
            <i class="fas fa-plus"></i> Request Lab Test
        </a>
        @endcan
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filters -->
    <form method="GET" action="{{ route('lab-tests.index') }}" class="mb-4 flex gap-2 flex-wrap">
        <input type="text" name="search" value="{{ $search }}"
               placeholder="Search patient or test name..."
               class="flex-1 border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
        <select name="type" class="border rounded-lg px-3 py-2">
            <option value="">All Types</option>
            @foreach(['Blood Test','Urine Test','X-Ray','ECG','Other'] as $t)
                <option value="{{ $t }}" {{ $type == $t ? 'selected' : '' }}>{{ $t }}</option>
            @endforeach
        </select>
        <select name="status" class="border rounded-lg px-3 py-2">
            <option value="">All Status</option>
            @foreach(['Pending','Processing','Completed','Cancelled'] as $s)
                <option value="{{ $s }}" {{ $status == $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>
        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg">Filter</button>
        <a href="{{ route('lab-tests.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded-lg">Clear</a>
    </form>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-blue-700 text-white">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Patient</th>
                    <th class="px-4 py-3">Test Type</th>
                    <th class="px-4 py-3">Test Name</th>
                    <th class="px-4 py-3">Requested By</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($labTests as $test)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3">
                        <p class="font-semibold">{{ $test->patient->full_name }}</p>
                        <p class="text-xs text-blue-600">{{ $test->patient->patient_id }}</p>
                    </td>
                    <td class="px-4 py-3">
                        @php
                            $typeColors = [
                                'Blood Test'  => 'bg-red-100 text-red-700',
                                'Urine Test'  => 'bg-yellow-100 text-yellow-700',
                                'X-Ray'       => 'bg-purple-100 text-purple-700',
                                'ECG'         => 'bg-green-100 text-green-700',
                                'Other'       => 'bg-gray-100 text-gray-700',
                            ];
                        @endphp
                        <span class="px-2 py-1 rounded-full text-xs {{ $typeColors[$test->test_type] ?? 'bg-gray-100' }}">
                            {{ $test->test_type }}
                        </span>
                    </td>
                    <td class="px-4 py-3 font-medium">{{ $test->test_name }}</td>
                    <td class="px-4 py-3">{{ $test->requestedBy->name }}</td>
                    <td class="px-4 py-3">{{ $test->requested_date }}</td>
                    <td class="px-4 py-3">
                        @php
                            $statusColors = [
                                'Pending'    => 'bg-yellow-100 text-yellow-700',
                                'Processing' => 'bg-blue-100 text-blue-700',
                                'Completed'  => 'bg-green-100 text-green-700',
                                'Cancelled'  => 'bg-red-100 text-red-700',
                            ];
                        @endphp
                        <span class="px-2 py-1 rounded-full text-xs {{ $statusColors[$test->status] }}">
                            {{ $test->status }}
                        </span>
                    </td>
                    <td class="px-4 py-3 flex gap-2">
                        <a href="{{ route('lab-tests.show', $test) }}"
                           class="bg-blue-100 text-blue-700 px-3 py-1 rounded text-xs hover:bg-blue-200">View</a>
                        @if($test->status === 'Pending')
                            @if(auth()->user()->hasRole('Nurse') || auth()->user()->hasRole('Admin'))
                            <a href="{{ route('lab-tests.show', $test) }}"
                               class="bg-green-100 text-green-700 px-3 py-1 rounded text-xs hover:bg-green-200">
                                Fill Results
                            </a>
                            @endif
                        @endif
                        @can('delete medical_records')
                        <form method="POST" action="{{ route('lab-tests.destroy', $test) }}"
                              onsubmit="return confirm('Delete this lab test?')">
                            @csrf @method('DELETE')
                            <button class="bg-red-100 text-red-700 px-3 py-1 rounded text-xs hover:bg-red-200">
                                Delete
                            </button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-gray-400">No lab tests found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $labTests->links() }}</div>
</div>
</body>
</html>