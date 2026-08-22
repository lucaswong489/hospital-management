<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Profile - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6 max-w-7xl mx-auto">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div class="flex items-center gap-4">
            <!-- Avatar -->
            <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center">
                <i class="fas fa-user text-blue-500 text-2xl"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $patient->full_name }}</h2>
                <div class="flex items-center gap-2 mt-1">
                    <span class="text-sm font-mono text-blue-600 bg-blue-50 px-2 py-0.5 rounded">
                        {{ $patient->patient_id }}
                    </span>
                    <span class="px-2 py-0.5 rounded-full text-xs
                        {{ $patient->status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $patient->status }}
                    </span>
                    <span class="px-2 py-0.5 rounded-full text-xs
                        {{ $patient->patient_type === 'Inpatient' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700' }}">
                        {{ $patient->patient_type ?? 'Outpatient' }}
                    </span>
                </div>
            </div>
        </div>
        <div class="flex gap-2">
            @can('edit patients')
            <a href="{{ route('patients.edit', $patient) }}"
               class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 text-sm flex items-center gap-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            @endcan
            <a href="{{ route('patients.index') }}"
               class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 text-sm flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 flex items-center gap-2">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 flex items-center gap-2">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <div class="flex gap-6">

        <!-- Left Sidebar -->
        <div class="w-56 flex-shrink-0">
            <div class="bg-white rounded-xl shadow-sm p-3 sticky top-6">

                <!-- Basic Section -->
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-3 mb-2">Patients</p>
                <button onclick="showTab('basic')" id="btn-basic"
                        class="sidebar-btn w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all bg-blue-50 text-blue-700 font-medium">
                    <i class="fas fa-user w-4"></i> Basic
                </button>
                <button onclick="showTab('demography')" id="btn-demography"
                        class="sidebar-btn w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all text-gray-600 hover:bg-gray-50">
                    <i class="fas fa-id-card w-4"></i> Demography
                </button>
                <button onclick="showTab('emergency')" id="btn-emergency"
                        class="sidebar-btn w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all text-gray-600 hover:bg-gray-50">
                    <i class="fas fa-phone-alt w-4"></i> Emergency Contact
                </button>
                <button onclick="showTab('insurance')" id="btn-insurance"
                        class="sidebar-btn w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all text-gray-600 hover:bg-gray-50">
                    <i class="fas fa-shield-alt w-4"></i> Insurance
                </button>
                <button onclick="showTab('documents')" id="btn-documents"
                        class="sidebar-btn w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all text-gray-600 hover:bg-gray-50">
                    <i class="fas fa-folder-open w-4"></i> Documents
                </button>

                <!-- Clinical Section -->
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-3 mt-4 mb-2">Clinical</p>
                <button onclick="showTab('appointments')" id="btn-appointments"
                        class="sidebar-btn w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all text-gray-600 hover:bg-gray-50">
                    <i class="fas fa-calendar-alt w-4"></i> Appointments
                </button>
                <button onclick="showTab('emr')" id="btn-emr"
                        class="sidebar-btn w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all text-gray-600 hover:bg-gray-50">
                    <i class="fas fa-file-medical w-4"></i> Medical Records
                </button>
                <button onclick="showTab('prescriptions')" id="btn-prescriptions"
                        class="sidebar-btn w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all text-gray-600 hover:bg-gray-50">
                    <i class="fas fa-prescription w-4"></i> Prescriptions
                </button>
                <button onclick="showTab('labtests')" id="btn-labtests"
        class="sidebar-btn w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all text-gray-600 hover:bg-gray-50">
    <i class="fas fa-flask w-4"></i> Lab Tests
</button>

                <!-- Billing Section -->
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-3 mt-4 mb-2">Billing</p>
                <button onclick="showTab('bills')" id="btn-bills"
                        class="sidebar-btn w-full text-left flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all text-gray-600 hover:bg-gray-50">
                    <i class="fas fa-file-invoice-dollar w-4"></i> Bills
                </button>

            </div>
        </div>

        <!-- Right Content -->
        <div class="flex-1">

            <!-- Basic Tab -->
            <div id="tab-basic" class="tab-content">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center gap-2">
                        <i class="fas fa-user text-blue-600"></i> Basic Information
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Full Name</p>
                            <p class="font-semibold text-gray-800 mt-1">{{ $patient->full_name }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wide">IC Number</p>
                            <p class="font-semibold text-gray-800 mt-1">{{ $patient->ic_number }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Gender</p>
                            <p class="font-semibold text-gray-800 mt-1">{{ $patient->gender }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Date of Birth</p>
                            <p class="font-semibold text-gray-800 mt-1">{{ $patient->date_of_birth }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Blood Type</p>
                            <p class="font-semibold text-gray-800 mt-1">{{ $patient->blood_type ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Patient Type</p>
                            <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-xs
                                {{ $patient->patient_type === 'Inpatient' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                {{ $patient->patient_type ?? 'Outpatient' }}
                            </span>
                        </div>
                    </div>

                    @if($patient->patient_type === 'Inpatient')
                    <div class="mt-6 pt-6 border-t">
                        <h4 class="text-sm font-semibold text-blue-700 mb-3">
                            <i class="fas fa-hospital"></i> Inpatient Details
                        </h4>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 bg-blue-50 rounded-lg p-4">
                            <div>
                                <p class="text-xs text-gray-400">Admission Date</p>
                                <p class="font-semibold">{{ $patient->admission_date ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Discharge Date</p>
                                <p class="font-semibold">{{ $patient->discharge_date ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Ward</p>
                                <p class="font-semibold">{{ $patient->ward ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Bed Number</p>
                                <p class="font-semibold">{{ $patient->bed_number ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Demography Tab -->
            <div id="tab-demography" class="tab-content hidden">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center gap-2">
                        <i class="fas fa-id-card text-blue-600"></i> Demography
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Phone</p>
                            <p class="font-semibold text-gray-800 mt-1">{{ $patient->phone }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Email</p>
                            <p class="font-semibold text-gray-800 mt-1">{{ $patient->email ?? '-' }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Address</p>
                            <p class="font-semibold text-gray-800 mt-1">{{ $patient->address ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Emergency Contact Tab -->
            <div id="tab-emergency" class="tab-content hidden">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center gap-2">
                        <i class="fas fa-phone-alt text-red-600"></i> Emergency Contact
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Contact Name</p>
                            <p class="font-semibold text-gray-800 mt-1">{{ $patient->emergency_contact_name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Contact Phone</p>
                            <p class="font-semibold text-gray-800 mt-1">{{ $patient->emergency_contact_phone ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Insurance Tab -->
            <div id="tab-insurance" class="tab-content hidden">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center gap-2">
                        <i class="fas fa-shield-alt text-green-600"></i> Insurance
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Insurance Provider</p>
                            <p class="font-semibold text-gray-800 mt-1">{{ $patient->insurance_provider ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Insurance Number</p>
                            <p class="font-semibold text-gray-800 mt-1">{{ $patient->insurance_number ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documents Tab -->
            <div id="tab-documents" class="tab-content hidden">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center gap-2">
                        <i class="fas fa-folder-open text-blue-600"></i> Documents
                    </h3>

                    @can('edit patients')
                    <form method="POST" action="{{ route('patient-documents.store', $patient) }}"
                          enctype="multipart/form-data" class="flex flex-wrap items-end gap-2 mb-6 bg-gray-50 rounded-lg p-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Document Type *</label>
                            <select name="document_type" class="border rounded-lg px-3 py-2 text-sm" required>
                                <option value="IC">IC</option>
                                <option value="Insurance">Insurance</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="flex-1 min-w-[200px]">
                            <label class="block text-xs font-medium text-gray-600 mb-1">File * (PDF/JPG/PNG, max 5MB)</label>
                            <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png"
                                   class="w-full border rounded-lg px-3 py-2 text-sm" required>
                        </div>
                        <button type="submit"
                                class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700 flex items-center gap-2">
                            <i class="fas fa-upload"></i> Upload
                        </button>
                    </form>
                    @endcan

                    @forelse($patient->documents as $doc)
                    <div class="flex items-center justify-between p-3 border-b last:border-0 hover:bg-gray-50">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center">
                                <i class="fas fa-file-alt text-blue-500"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-sm">{{ $doc->file_name }}</p>
                                <p class="text-xs text-gray-400">
                                    {{ $doc->document_type }} &middot; {{ $doc->created_at->format('d/m/Y H:i') }}
                                    &middot; By {{ $doc->uploadedBy->name ?? 'Unknown' }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('patient-documents.download', $doc) }}"
                               class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs hover:bg-blue-200">
                                <i class="fas fa-download"></i> Download
                            </a>
                            @can('delete patients')
                            <form method="POST" action="{{ route('patient-documents.destroy', $doc) }}"
                                  onsubmit="return confirm('Delete this document?')">
                                @csrf @method('DELETE')
                                <button class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs hover:bg-red-200">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                            @endcan
                        </div>
                    </div>
                    @empty
                    <p class="text-center text-gray-400 py-8">No documents found.</p>
                    @endforelse
                </div>
            </div>

            <!-- Appointments Tab -->
            <div id="tab-appointments" class="tab-content hidden">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2">
                            <i class="fas fa-calendar-alt text-green-600"></i> Appointments
                        </h3>
                        @can('create appointments')
                        <a href="{{ route('appointments.create', ['patient_id' => $patient->id]) }}"
                           class="bg-green-600 text-white px-3 py-1.5 rounded-lg text-sm hover:bg-green-700">
                            + New Appointment
                        </a>
                        @endcan
                    </div>
                    @php $appointments = $patient->appointments()->with('doctor')->get(); @endphp
                    @forelse($appointments as $appt)
                    <div class="flex items-center gap-4 p-3 border-b last:border-0 hover:bg-gray-50 rounded-lg">
                        <div class="w-14 text-center bg-green-100 rounded-lg py-2">
                            <p class="text-xs font-bold text-green-700">
                                {{ \Carbon\Carbon::parse($appt->appointment_time)->format('H:i') }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ \Carbon\Carbon::parse($appt->appointment_date)->format('d/m') }}
                            </p>
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-sm">{{ $appt->purpose ?? 'General Checkup' }}</p>
                            <p class="text-xs text-gray-400">{{ $appt->doctor->name }}</p>
                        </div>
                        @php
                            $colors = ['Pending'=>'bg-yellow-100 text-yellow-700','Confirmed'=>'bg-green-100 text-green-700','Cancelled'=>'bg-red-100 text-red-700','Completed'=>'bg-blue-100 text-blue-700'];
                        @endphp
                        <span class="px-2 py-1 rounded-full text-xs {{ $colors[$appt->status] ?? '' }}">
                            {{ $appt->status }}
                        </span>
                        <a href="{{ route('appointments.show', $appt) }}"
                           class="text-blue-600 text-xs hover:underline">View</a>
                    </div>
                    @empty
                    <p class="text-center text-gray-400 py-8">No appointments found.</p>
                    @endforelse
                </div>
            </div>

            <!-- Medical Records Tab -->
            <div id="tab-emr" class="tab-content hidden">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2">
                            <i class="fas fa-file-medical text-blue-600"></i> Medical Records
                        </h3>
                        @can('create medical_records')
                        <a href="{{ route('medical-records.create', ['patient_id' => $patient->id]) }}"
                           class="bg-blue-600 text-white px-3 py-1.5 rounded-lg text-sm hover:bg-blue-700">
                            + New Record
                        </a>
                        @endcan
                    </div>
                    @php $records = $patient->medicalRecords()->with('doctor')->get(); @endphp
                    @forelse($records as $record)
                    <div class="flex gap-4 mb-3">
                        <div class="flex flex-col items-center">
                            <div class="w-3 h-3 rounded-full bg-blue-500 mt-1.5"></div>
                            @if(!$loop->last)
                                <div class="w-0.5 bg-gray-200 flex-1 my-1"></div>
                            @endif
                        </div>
                        <div class="flex-1 bg-gray-50 rounded-lg p-4 mb-1">
                            <div class="flex justify-between">
                                <div>
                                    <p class="text-xs text-gray-400">{{ $record->visit_date }}</p>
                                    <p class="font-semibold text-sm mt-0.5">{{ $record->diagnosis }}</p>
                                    <p class="text-xs text-gray-500 mt-1">{{ Str::limit($record->symptoms, 60) }}</p>
                                    <p class="text-xs text-gray-400 mt-1">By {{ $record->doctor->name }}</p>
                                </div>
                                <div class="flex flex-col items-end gap-2">
                                    @php
                                        $rColors = ['Active'=>'bg-green-100 text-green-700','Resolved'=>'bg-blue-100 text-blue-700','Follow-up'=>'bg-yellow-100 text-yellow-700'];
                                    @endphp
                                    <span class="px-2 py-0.5 rounded-full text-xs {{ $rColors[$record->status] ?? '' }}">
                                        {{ $record->status }}
                                    </span>
                                    <a href="{{ route('medical-records.show', $record) }}"
                                       class="text-blue-600 text-xs hover:underline">View →</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <p class="text-center text-gray-400 py-8">No medical records found.</p>
                    @endforelse
                </div>
            </div>

            <!-- Prescriptions Tab -->
            <div id="tab-prescriptions" class="tab-content hidden">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4 flex items-center gap-2">
                        <i class="fas fa-prescription text-purple-600"></i> Prescriptions
                    </h3>
                    @php
                        $prescriptions = \App\Models\Prescription::whereHas('medicalRecord', function($q) use ($patient) {
                            $q->where('patient_id', $patient->id);
                        })->with(['doctor', 'items.medicine'])->latest()->get();
                    @endphp
                    @forelse($prescriptions as $rx)
                    <div class="border rounded-lg p-4 mb-3 hover:bg-gray-50">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="font-semibold text-sm">Prescription #{{ $rx->id }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">
                                    {{ $rx->prescribed_date }} · By {{ $rx->doctor->name }}
                                </p>
                                <div class="flex flex-wrap gap-1 mt-2">
                                    @foreach($rx->items as $item)
                                    <span class="bg-purple-50 text-purple-700 px-2 py-0.5 rounded text-xs">
                                        {{ $item->medicine->name }}
                                    </span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="flex gap-2 items-center">
                                <span class="px-2 py-0.5 rounded-full text-xs
                                    {{ $rx->status === 'Active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $rx->status }}
                                </span>
                                <a href="{{ route('prescriptions.show', $rx) }}"
                                   class="text-blue-600 text-xs hover:underline">View →</a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <p class="text-center text-gray-400 py-8">No prescriptions found.</p>
                    @endforelse
                </div>
            </div>

            <!-- Lab Tests Tab -->
<div id="tab-labtests" class="tab-content hidden">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2">
                <i class="fas fa-flask text-blue-600"></i> Lab Tests
            </h3>
            @can('create medical_records')
            <a href="{{ route('lab-tests.create', ['patient_id' => $patient->id]) }}"
               class="bg-blue-600 text-white px-3 py-1.5 rounded-lg text-sm hover:bg-blue-700">
                + Request Lab Test
            </a>
            @endcan
        </div>
        @php $labTests = $patient->labTests()->with('requestedBy')->get(); @endphp
        @forelse($labTests as $test)
        <div class="flex items-center gap-4 p-3 border-b last:border-0 hover:bg-gray-50">
            <div class="flex-1">
                <p class="font-semibold text-sm">{{ $test->test_name }}</p>
                <p class="text-xs text-gray-400">
                    {{ $test->test_type }} · {{ $test->requested_date }} · By {{ $test->requestedBy->name }}
                </p>
            </div>
            @php
                $statusColors = ['Pending'=>'bg-yellow-100 text-yellow-700','Processing'=>'bg-blue-100 text-blue-700','Completed'=>'bg-green-100 text-green-700','Cancelled'=>'bg-red-100 text-red-700'];
            @endphp
            <span class="px-2 py-1 rounded-full text-xs {{ $statusColors[$test->status] }}">
                {{ $test->status }}
            </span>
            <a href="{{ route('lab-tests.show', $test) }}"
               class="text-blue-600 text-xs hover:underline">View →</a>
        </div>
        @empty
        <p class="text-center text-gray-400 py-8">No lab tests found.</p>
        @endforelse
    </div>
</div>

            <!-- Bills Tab -->
<!-- Bills Tab -->
<div id="tab-bills" class="tab-content hidden">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2">
                <i class="fas fa-file-invoice-dollar text-yellow-600"></i> Bills
            </h3>
            @can('create bills')
            <a href="{{ route('billing.create', ['patient_id' => $patient->id]) }}"
               class="bg-blue-600 text-white px-3 py-1.5 rounded-lg text-sm hover:bg-blue-700">
                + Generate Bill
            </a>
            @endcan
        </div>
        @php $bills = $patient->bills()->with('createdBy')->get(); @endphp
        @forelse($bills as $bill)
        <div class="flex items-center justify-between p-3 border-b last:border-0 hover:bg-gray-50">
            <div>
                <p class="font-semibold text-sm text-blue-600">{{ $bill->bill_number }}</p>
                <p class="text-xs text-gray-400">
                    {{ $bill->created_at->format('d/m/Y') }} ·
                    {{ $bill->items->count() }} items ·
                    By {{ $bill->createdBy->name }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                <p class="font-bold text-sm">RM {{ number_format($bill->grand_total, 2) }}</p>
                @php $statusColors = ['Unpaid'=>'bg-yellow-100 text-yellow-700','Paid'=>'bg-green-100 text-green-700','Cancelled'=>'bg-red-100 text-red-700']; @endphp
                <span class="px-2 py-0.5 rounded-full text-xs {{ $statusColors[$bill->status] }}">
                    {{ $bill->status }}
                </span>
                <a href="{{ route('billing.show', $bill) }}"
                   class="text-blue-600 text-xs hover:underline">View →</a>
            </div>
        </div>
        @empty
        <p class="text-center text-gray-400 py-8">No bills found.</p>
        @endforelse
    </div>
</div>

        </div>
    </div>
</div>

<script>
function showTab(tabName) {
    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    // Remove active from all buttons
    document.querySelectorAll('.sidebar-btn').forEach(el => {
        el.classList.remove('bg-blue-50', 'text-blue-700', 'font-medium');
        el.classList.add('text-gray-600', 'hover:bg-gray-50');
    });

    // Show selected tab
    document.getElementById('tab-' + tabName).classList.remove('hidden');

    // Set active button
    const btn = document.getElementById('btn-' + tabName);
    btn.classList.add('bg-blue-50', 'text-blue-700', 'font-medium');
    btn.classList.remove('text-gray-600', 'hover:bg-gray-50');
}
</script>

</body>
</html>