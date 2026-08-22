<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Patient - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">

@include('layouts.navbar')

<div class="p-6 max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold text-gray-700 mb-6">Edit Patient — {{ $patient->patient_id }}</h2>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('patients.update', $patient) }}" class="bg-white rounded-lg shadow p-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                <input type="text" name="full_name" value="{{ old('full_name', $patient->full_name) }}"
                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">IC Number *</label>
                <input type="text" name="ic_number" value="{{ old('ic_number', $patient->ic_number) }}"
                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Gender *</label>
                <select name="gender" class="w-full border rounded-lg px-3 py-2" required>
                    <option value="Male" {{ old('gender', $patient->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender', $patient->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth *</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $patient->date_of_birth) }}"
                       class="w-full border rounded-lg px-3 py-2" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone *</label>
                <input type="text" name="phone" value="{{ old('phone', $patient->phone) }}"
                       class="w-full border rounded-lg px-3 py-2" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $patient->email) }}"
                       class="w-full border rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Blood Type</label>
                <select name="blood_type" class="w-full border rounded-lg px-3 py-2">
                    <option value="">-- Select --</option>
                    @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt)
                        <option value="{{ $bt }}" {{ old('blood_type', $patient->blood_type) == $bt ? 'selected' : '' }}>{{ $bt }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full border rounded-lg px-3 py-2">
                    <option value="Active" {{ old('status', $patient->status) == 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ old('status', $patient->status) == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Emergency Contact Name</label>
                <input type="text" name="emergency_contact_name"
                       value="{{ old('emergency_contact_name', $patient->emergency_contact_name) }}"
                       class="w-full border rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Emergency Contact Phone</label>
                <input type="text" name="emergency_contact_phone"
                       value="{{ old('emergency_contact_phone', $patient->emergency_contact_phone) }}"
                       class="w-full border rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Insurance Provider</label>
                <input type="text" name="insurance_provider"
                       value="{{ old('insurance_provider', $patient->insurance_provider) }}"
                       class="w-full border rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Insurance Number</label>
                <input type="text" name="insurance_number"
                       value="{{ old('insurance_number', $patient->insurance_number) }}"
                       class="w-full border rounded-lg px-3 py-2">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                <textarea name="address" rows="3"
                          class="w-full border rounded-lg px-3 py-2">{{ old('address', $patient->address) }}</textarea>
            </div>

            <!-- Patient Type -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Patient Type *</label>
                <div class="flex gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="patient_type" value="Outpatient"
                               {{ old('patient_type', $patient->patient_type) == 'Outpatient' ? 'checked' : '' }}
                               onchange="toggleInpatient(this.value)"
                               class="text-blue-600">
                        <span class="text-sm font-medium">Outpatient</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="patient_type" value="Inpatient"
                               {{ old('patient_type', $patient->patient_type) == 'Inpatient' ? 'checked' : '' }}
                               onchange="toggleInpatient(this.value)"
                               class="text-blue-600">
                        <span class="text-sm font-medium">Inpatient</span>
                    </label>
                </div>
            </div>

            <!-- Inpatient Fields -->
            <div id="inpatient-fields"
                 class="md:col-span-2 {{ old('patient_type', $patient->patient_type) == 'Inpatient' ? '' : 'hidden' }}">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-sm font-semibold text-blue-700 mb-4">🏥 Inpatient Details</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Admission Date</label>
                            <input type="date" name="admission_date"
                                   value="{{ old('admission_date', $patient->admission_date) }}"
                                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Discharge Date</label>
                            <input type="date" name="discharge_date"
                                   value="{{ old('discharge_date', $patient->discharge_date) }}"
                                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Ward</label>
                            <input type="text" name="ward"
                                   value="{{ old('ward', $patient->ward) }}"
                                   placeholder="e.g. Ward A, ICU"
                                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Bed Number</label>
                            <input type="text" name="bed_number"
                                   value="{{ old('bed_number', $patient->bed_number) }}"
                                   placeholder="e.g. B-12"
                                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-6 flex gap-3">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                Update Patient
            </button>
            <a href="{{ route('patients.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
function toggleInpatient(value) {
    const fields = document.getElementById('inpatient-fields');
    if (value === 'Inpatient') {
        fields.classList.remove('hidden');
    } else {
        fields.classList.add('hidden');
    }
}
</script>

</body>
</html>