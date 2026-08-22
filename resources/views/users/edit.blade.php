<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6 max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">
            <i class="fas fa-user-edit text-yellow-600"></i> Edit User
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

    <form method="POST" action="{{ route('users.update', $user) }}" class="bg-white rounded-xl shadow-sm p-6 space-y-5">
        @csrf @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
            <div class="relative">
                <i class="fas fa-user absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="w-full border rounded-lg pl-9 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
            <div class="relative">
                <i class="fas fa-envelope absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="w-full border rounded-lg pl-9 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Role *</label>
            <div class="relative">
                <i class="fas fa-user-tag absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                <select name="role"
                        class="w-full border rounded-lg pl-9 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                    @foreach($roles as $r)
                        <option value="{{ $r->name }}" {{ old('role', $userRole) == $r->name ? 'selected' : '' }}>
                            {{ $r->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Password Section -->
        <div class="border-t pt-4">
            <p class="text-sm font-medium text-gray-700 mb-3">
                <i class="fas fa-key text-gray-400"></i>
                Change Password
                <span class="text-xs text-gray-400 font-normal">(leave blank to keep current password)</span>
            </p>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                        <input type="password" name="password" id="password"
                               placeholder="Leave blank to keep current"
                               class="w-full border rounded-lg pl-9 pr-10 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <button type="button" onclick="togglePwd('password', 'eye1')"
                                class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600">
                            <i class="fas fa-eye text-sm" id="eye1"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                        <input type="password" name="password_confirmation" id="password2"
                               placeholder="Re-enter new password"
                               class="w-full border rounded-lg pl-9 pr-10 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <button type="button" onclick="togglePwd('password2', 'eye2')"
                                class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600">
                            <i class="fas fa-eye text-sm" id="eye2"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit"
                    class="bg-yellow-500 text-white px-6 py-2 rounded-lg hover:bg-yellow-600 flex items-center gap-2">
                <i class="fas fa-save"></i> Update User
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