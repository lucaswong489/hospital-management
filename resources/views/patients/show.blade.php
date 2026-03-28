<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Profile - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<nav class="bg-blue-800 text-white px-6 py-4 flex justify-between items-center">
    <h1 class="text-xl font-bold">🏥 Hospital Management System</h1>
    <a href="{{ route('patients.index') }}" class="text-sm hover:underline">← Back to Patients</a>
</nav>

<div class="p-6 max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">Patient Profile</h2>
        <a href="{{ route('patients.edit', $patient) }}"
           class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600">
            Edit Profile
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <!-- Patient ID Badge -->
        <div class="flex items-center gap-4 mb-6 pb-6 border-b">
            <div class="bg-blue-100 text-blue-700 text-2xl font-bold px-6 py-4 rounded-lg">
                {{ $patient->patient_id }}
            </div>
            <div>
                <h3 class="text-2xl font-bold text-gray-800">{{ $patient->full_name }}</h3>
                <p class="text-gray-500">{{ $patient->gender }} · {{ $patient->blood_type ?? 'Blood type not set' }}</p>
                <span class="px-2 py-1 rounded-full text-xs
                    {{ $patient->status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                    {{ $patient->status }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-sm text-gray-500">IC Number</p>
                <p class="font-semibold">{{ $patient->ic_number }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Date of Birth</p>
                <p class="font-semibold">{{ $patient->date_of_birth }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Phone</p>
                <p class="font-semibold">{{ $patient->phone }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="font-semibold">{{ $patient->email ?? '-' }}</p>
            </div>
            <div class="md:col-span-2">
                <p class="text-sm text-gray-500">Address</p>
                <p class="font-semibold">{{ $patient->address ?? '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Emergency Contact</p>
                <p class="font-semibold">{{ $patient->emergency_contact_name ?? '-' }}</p>
                <p class="text-sm text-gray-600">{{ $patient->emergency_contact_phone ?? '' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Insurance</p>
                <p class="font-semibold">{{ $patient->insurance_provider ?? '-' }}</p>
                <p class="text-sm text-gray-600">{{ $patient->insurance_number ?? '' }}</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>