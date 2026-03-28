<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Appointment - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<nav class="bg-blue-800 text-white px-6 py-4 flex justify-between items-center">
    <h1 class="text-xl font-bold">🏥 Hospital Management System</h1>
    <a href="{{ route('appointments.index') }}" class="text-sm hover:underline">← Back to Appointments</a>
</nav>

<div class="p-6 max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold text-gray-700 mb-6">Book New Appointment</h2>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('appointments.store') }}" class="bg-white rounded-lg shadow p-6">
        @csrf
        <div class="grid grid-cols-1 gap-6">

            <!-- Patient -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Patient *</label>
                <select name="patient_id" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                    <option value="">-- Select Patient --</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" {{ old('patient_id') == $patient->id ? 'selected' : '' }}>
                            {{ $patient->patient_id }} — {{ $patient->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Doctor -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Doctor *</label>
                <select name="user_id" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                    <option value="">-- Select Doctor --</option>
                    @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}" {{ old('user_id') == $doctor->id ? 'selected' : '' }}>
                            {{ $doctor->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Date -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Appointment Date *</label>
                <input type="date" name="appointment_date" value="{{ old('appointment_date') }}"
                       min="{{ date('Y-m-d') }}"
                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
            </div>

            <!-- Time -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Appointment Time *</label>
                <select name="appointment_time" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                    <option value="">-- Select Time --</option>
                    @php
                        $times = ['08:00','08:30','09:00','09:30','10:00','10:30','11:00','11:30',
                                  '14:00','14:30','15:00','15:30','16:00','16:30','17:00'];
                    @endphp
                    @foreach($times as $time)
                        <option value="{{ $time }}" {{ old('appointment_time') == $time ? 'selected' : '' }}>
                            {{ $time }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Purpose -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Purpose</label>
                <input type="text" name="purpose" value="{{ old('purpose') }}"
                       placeholder="e.g. General Checkup, Follow-up..."
                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <!-- Notes -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                <textarea name="notes" rows="3"
                          class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">{{ old('notes') }}</textarea>
            </div>

        </div>

        <div class="mt-6 flex gap-3">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                Book Appointment
            </button>
            <a href="{{ route('appointments.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">
                Cancel
            </a>
        </div>
    </form>
</div>
</body>
</html>