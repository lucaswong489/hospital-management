<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add User - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6 max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">
            <i class="fas fa-user-plus text-blue-600"></i> Add New User
        </h2>
        <a href="{{ route('users.index') }}"
           class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 text-sm">
            ← Back
        </a>
    </div>

    @if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('users.store') }}" class="bg-white rounded-xl shadow-sm p-6 space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
            <div class="relative">
                <i class="fas fa-user absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                <input type="text" name="name" value="{{ old('name') }}"
                       placeholder="e.g. Dr. Ahmad bin Ali"
                       class="w-full border rounded-lg pl-9 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
            <div class="relative">
                <i class="fas fa-envelope absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                <input type="email" name="email" value="{{ old('email') }}"
                       placeholder="e.g. doctor@hospital.com"
                       class="w-full border rounded-lg pl-9 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Role *</label>
            <div class="relative">
                <i class="fas fa-user-tag absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                <select name="role"
                        class="w-full border rounded-lg pl-9 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                    <option value="">-- Select Role --</option>
                    @foreach($roles as $r)
                        <option value="{{ $r->name }}" {{ old('role') == $r->name ? 'selected' : '' }}>
                            {{ $r->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password *</label>
            <div class="relative">
                <i class="fas fa-lock absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                <input type="password" name="password" id="password"
                       placeholder="Minimum 8 characters"
                       class="w-full border rounded-lg pl-9 pr-10 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                <button type="button" onclick="togglePwd('password', 'eye1')"
                        class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600">
                    <i class="fas fa-eye text-sm" id="eye1"></i>
                </button>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password *</label>
            <div class="relative">
                <i class="fas fa-lock absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                <input type="password" name="password_confirmation" id="password2"
                       placeholder="Re-enter password"
                       class="w-full border rounded-lg pl-9 pr-10 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                <button type="button" onclick="togglePwd('password2', 'eye2')"
                        class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600">
                    <i class="fas fa-eye text-sm" id="eye2"></i>
                </button>
            </div>
        </div>

        <!-- Role Info Box -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-sm text-blue-700">
            <p class="font-semibold mb-2"><i class="fas fa-info-circle"></i> Role Permissions</p>
            <ul class="space-y-1 text-xs">
                <li><span class="font-semibold">Admin</span> — Full access to all modules</li>
                <li><span class="font-semibold">Doctor</span> — EMR, Prescription, Vitals view, Appointments</li>
                <li><span class="font-semibold">Nurse</span> — Vitals, Lab Tests, Medical Records</li>
                <li><span class="font-semibold">Pharmacist</span> — Inventory, Prescriptions, Dispense</li>
                <li><span class="font-semibold">HR Staff</span> — Employees, Attendance, Payroll</li>
                <li><span class="font-semibold">Receptionist</span> — Patient Registration, Queue, Appointments, Billing</li>
            </ul>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 flex items-center gap-2">
                <i class="fas fa-save"></i> Create User
            </button>
            <a href="{{ route('users.index') }}"
               class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
function togglePwd(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
</body>
</html>