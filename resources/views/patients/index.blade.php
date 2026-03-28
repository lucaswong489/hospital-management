<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patients - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<!-- Navbar -->
<nav class="bg-blue-800 text-white px-6 py-4 flex justify-between items-center">
    <h1 class="text-xl font-bold">🏥 Hospital Management System</h1>
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.dashboard') }}" class="text-sm hover:underline">Dashboard</a>
        <span>{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="bg-red-500 px-3 py-1 rounded text-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">👥 Patient List</h2>
        <a href="{{ route('patients.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + Register New Patient
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Search Bar -->
    <form method="GET" action="{{ route('patients.index') }}" class="mb-4">
        <div class="flex gap-2">
            <input type="text" name="search" value="{{ $search }}"
                   placeholder="Search by name, IC, phone or Patient ID..."
                   class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Search</button>
            @if($search)
                <a href="{{ route('patients.index') }}"
                   class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500">Clear</a>
            @endif
        </div>
    </form>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-blue-700 text-white">
                <tr>
                    <th class="px-4 py-3">Patient ID</th>
                    <th class="px-4 py-3">Full Name</th>
                    <th class="px-4 py-3">IC Number</th>
                    <th class="px-4 py-3">Gender</th>
                    <th class="px-4 py-3">Phone</th>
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
                            {{ $patient->status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $patient->status }}
                        </span>
                    </td>
                    <td class="px-4 py-3 flex gap-2">
                        <a href="{{ route('patients.show', $patient) }}"
                           class="bg-blue-100 text-blue-700 px-3 py-1 rounded hover:bg-blue-200 text-xs">View</a>
                        <a href="{{ route('patients.edit', $patient) }}"
                           class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded hover:bg-yellow-200 text-xs">Edit</a>
                        <form method="POST" action="{{ route('patients.destroy', $patient) }}"
                              onsubmit="return confirm('Delete this patient?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-100 text-red-700 px-3 py-1 rounded hover:bg-red-200 text-xs">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-400">No patients found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $patients->links() }}
    </div>
</div>

</body>
</html>