<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Employee - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')
<div class="p-6 max-w-3xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">
            <i class="fas fa-user-plus text-teal-600"></i> Add Employee
        </h2>
        <a href="{{ route('employees.index') }}"
           class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 text-sm">← Back</a>
    </div>

    @if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('employees.store') }}" class="bg-white rounded-xl shadow-sm p-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">User Account *</label>
                <select name="user_id" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400" required>
                    <option value="">-- Select User Account --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->getRoleNames()->first() ?? 'No Role' }}) — {{ $user->email }}
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-400 mt-1">Only users without an employee profile are shown</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Department *</label>
                <select name="department" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400" required>
                    <option value="">-- Select Department --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept }}" {{ old('department') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Position *</label>
                <input type="text" name="position" value="{{ old('position') }}"
                       placeholder="e.g. Senior Doctor, Staff Nurse"
                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone *</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                       placeholder="e.g. 0123456789"
                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Join Date *</label>
                <input type="date" name="join_date" value="{{ old('join_date', date('Y-m-d')) }}"
                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400" required>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Basic Salary (RM) *</label>
                <input type="number" name="basic_salary" value="{{ old('basic_salary') }}"
                       placeholder="e.g. 5000.00" step="0.01" min="0"
                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400" required>
            </div>

        </div>

        <div class="mt-6 flex gap-3">
            <button type="submit" class="bg-teal-600 text-white px-6 py-2 rounded-lg hover:bg-teal-700 flex items-center gap-2">
                <i class="fas fa-save"></i> Add Employee
            </button>
            <a href="{{ route('employees.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">Cancel</a>
        </div>
    </form>
</div>
</body>
</html>