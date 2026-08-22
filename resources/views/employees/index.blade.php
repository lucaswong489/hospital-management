<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employees - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')
<div class="p-6 max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-700">
                <i class="fas fa-user-tie text-teal-600"></i> Employees
            </h2>
            <p class="text-sm text-gray-400 mt-1">Manage hospital staff</p>
        </div>
        @can('create employees')
        <a href="{{ route('employees.create') }}"
           class="bg-teal-600 text-white px-4 py-2 rounded-lg hover:bg-teal-700 flex items-center gap-2">
            <i class="fas fa-user-plus"></i> Add Employee
        </a>
        @endcan
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 flex items-center gap-2">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    <!-- Stats -->
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-teal-500">
            <p class="text-xs text-gray-400">Total Employees</p>
            <p class="text-2xl font-bold text-teal-600">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-green-500">
            <p class="text-xs text-gray-400">Active</p>
            <p class="text-2xl font-bold text-green-600">{{ $stats['active'] }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-red-500">
            <p class="text-xs text-gray-400">Inactive</p>
            <p class="text-2xl font-bold text-red-600">{{ $stats['inactive'] }}</p>
        </div>
    </div>

    <!-- Filter -->
    <form method="GET" action="{{ route('employees.index') }}" class="mb-4 flex gap-2 flex-wrap">
        <input type="text" name="search" value="{{ $search }}"
               placeholder="Search name or employee ID..."
               class="flex-1 border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400">
        <select name="department" class="border rounded-lg px-3 py-2">
            <option value="">All Departments</option>
            @foreach($departments as $dept)
                <option value="{{ $dept }}" {{ $department == $dept ? 'selected' : '' }}>{{ $dept }}</option>
            @endforeach
        </select>
        <select name="status" class="border rounded-lg px-3 py-2">
            <option value="">All Status</option>
            <option value="Active" {{ $status == 'Active' ? 'selected' : '' }}>Active</option>
            <option value="Inactive" {{ $status == 'Inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        <button class="bg-teal-600 text-white px-4 py-2 rounded-lg">Filter</button>
        <a href="{{ route('employees.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded-lg">Clear</a>
    </form>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-teal-700 text-white">
                <tr>
                    <th class="px-4 py-3">Employee ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Department</th>
                    <th class="px-4 py-3">Position</th>
                    <th class="px-4 py-3">Phone</th>
                    <th class="px-4 py-3">Salary (RM)</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($employees as $employee)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-mono font-bold text-teal-600">{{ $employee->employee_id }}</td>
                    <td class="px-4 py-3">
                        <p class="font-semibold">{{ $employee->user->name }}</p>
                        <p class="text-xs text-gray-400">{{ $employee->user->email }}</p>
                    </td>
                    <td class="px-4 py-3">{{ $employee->department }}</td>
                    <td class="px-4 py-3">{{ $employee->position }}</td>
                    <td class="px-4 py-3">{{ $employee->phone }}</td>
                    <td class="px-4 py-3">{{ number_format($employee->basic_salary, 2) }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded-full text-xs
                            {{ $employee->status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $employee->status }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-1 flex-wrap">
                            <a href="{{ route('employees.show', $employee) }}"
                               class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs hover:bg-blue-200">View</a>
                            @can('edit employees')
                            <a href="{{ route('employees.edit', $employee) }}"
                               class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs hover:bg-yellow-200">Edit</a>
                            @endcan
                            <a href="{{ route('attendances.history', $employee) }}"
                               class="bg-teal-100 text-teal-700 px-2 py-1 rounded text-xs hover:bg-teal-200">Attendance</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-10 text-center text-gray-400">No employees found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $employees->links() }}</div>
</div>
</body>
</html>