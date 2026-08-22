<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patients - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">

@include('layouts.navbar')

<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">👥 Patient List</h2>
        @can('create patients')
        <a href="{{ route('patients.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + Register New Patient
        </a>
        @endcan
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('patients.index') }}" class="mb-4">
        <div class="flex gap-2">
            <input type="text" name="search" value="{{ $search }}"
                   placeholder="Search by name, IC, phone or Patient ID..."
                   class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <select name="type" class="border rounded-lg px-3 py-2">
                <option value="">All Types</option>
                <option value="Outpatient" {{ request('type') == 'Outpatient' ? 'selected' : '' }}>Outpatient</option>
                <option value="Inpatient" {{ request('type') == 'Inpatient' ? 'selected' : '' }}>Inpatient</option>
            </select>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Search</button>
            @if($search || request('type'))
                <a href="{{ route('patients.index') }}"
                   class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500">Clear</a>
            @endif
        </div>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-blue-700 text-white">
                <tr>
                    <th class="px-4 py-3">Patient ID</th>
                    <th class="px-4 py-3">Full Name</th>
                    <th class="px-4 py-3">IC Number</th>
                    <th class="px-4 py-3">Gender</th>
                    <th class="px-4 py-3">Phone</th>
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($patients as $patient)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-mono font-bold text-blue-600">{{ $patient->patient_id }}</td>
                    <td class="px-4 py-3">{{ $patient->full_name }}</td>
                    <td class="px-4 py-3">{{ $patient->ic_number }}</td>
                    <td class="px-4 py-3">{{ $patient->gender }}</td>
                    <td class="px-4 py-3">{{ $patient->phone }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs
                            {{ $patient->patient_type === 'Inpatient' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                            {{ $patient->patient_type ?? 'Outpatient' }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs
                            {{ $patient->status === 'Active' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700' }}">
                            {{ $patient->status }}
                        </span>
                    </td>
                    <td class="px-4 py-3 flex gap-2">
                        <a href="{{ route('patients.show', $patient) }}"
                           class="bg-blue-100 text-blue-700 px-3 py-1 rounded hover:bg-blue-200 text-xs">View</a>
                        @can('edit patients')
                        <a href="{{ route('patients.edit', $patient) }}"
                           class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded hover:bg-yellow-200 text-xs">Edit</a>
                        @endcan
                        @can('delete patients')
                        <form method="POST" action="{{ route('patients.destroy', $patient) }}"
                              onsubmit="return confirm('Delete this patient?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-100 text-red-700 px-3 py-1 rounded hover:bg-red-200 text-xs">
                                Delete
                            </button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-gray-400">No patients found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $patients->links() }}</div>
</div>

</body>
</html>