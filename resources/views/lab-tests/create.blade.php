<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Request Lab Test - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6 max-w-3xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">
            <i class="fas fa-flask text-blue-600"></i> Request Lab Test
        </h2>
        <a href="{{ route('lab-tests.index') }}"
           class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 text-sm">← Back</a>
    </div>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('lab-tests.store') }}" class="bg-white rounded-xl shadow-sm p-6">
        @csrf

@if($selectedRecord)
    <input type="hidden" name="medical_record_id" value="{{ $selectedRecord->id }}">
@endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Patient -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Patient *</label>
                <select name="patient_id" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                    <option value="">-- Select Patient --</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}"
                            {{ old('patient_id', $selectedPatient?->id) == $patient->id ? 'selected' : '' }}>
                            {{ $patient->patient_id }} — {{ $patient->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Test Type -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Test Type *</label>
                <select name="test_type" id="test_type" onchange="loadTestNames()"
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                    <option value="">-- Select Type --</option>
                    @foreach(array_keys($testPanels) as $type)
                        <option value="{{ $type }}" {{ old('test_type') == $type ? 'selected' : '' }}>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Test Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Test Name *</label>
                <select name="test_name" id="test_name"
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                    <option value="">-- Select Test Type First --</option>
                </select>
            </div>

            <!-- Date -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Requested Date *</label>
                <input type="date" name="requested_date" value="{{ old('requested_date', date('Y-m-d')) }}"
                       class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
            </div>

            <!-- Clinical Notes -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Clinical Notes / Reason</label>
                <textarea name="clinical_notes" rows="3"
                          placeholder="Reason for test, relevant symptoms..."
                          class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">{{ old('clinical_notes') }}</textarea>
            </div>

        </div>

        <!-- Preview Parameters -->
        <div id="parameters-preview" class="hidden mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <p class="text-sm font-semibold text-blue-700 mb-2">
                <i class="fas fa-list"></i> Parameters that will be included:
            </p>
            <div id="parameters-list" class="flex flex-wrap gap-2"></div>
        </div>

        <div class="mt-6 flex gap-3">
            <button type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 flex items-center gap-2">
                <i class="fas fa-paper-plane"></i> Submit Request
            </button>
            <a href="{{ route('lab-tests.index') }}"
               class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">Cancel</a>
        </div>
    </form>
</div>

<script>
const testPanels = @json($testPanels);

function loadTestNames() {
    const type = document.getElementById('test_type').value;
    const testNameSelect = document.getElementById('test_name');
    const tests = testPanels[type] || [];

    testNameSelect.innerHTML = '<option value="">-- Select Test --</option>';
    tests.forEach(test => {
        const option = document.createElement('option');
        option.value = test;
        option.textContent = test;
        testNameSelect.appendChild(option);
    });

    document.getElementById('parameters-preview').classList.add('hidden');
}

document.getElementById('test_name').addEventListener('change', function() {
    const testName = this.value;
    if (!testName) return;

    fetch(`/api/lab-test-parameters?test_name=${encodeURIComponent(testName)}`)
        .then(res => res.json())
        .then(params => {
            const preview = document.getElementById('parameters-preview');
            const list = document.getElementById('parameters-list');

            if (params.length > 0) {
                list.innerHTML = params.map(p =>
                    `<span class="bg-white border border-blue-300 text-blue-700 px-2 py-1 rounded text-xs">
                        ${p.parameter} (${p.unit || '-'}) | Ref: ${p.reference_range || '-'}
                    </span>`
                ).join('');
                preview.classList.remove('hidden');
            } else {
                preview.classList.add('hidden');
            }
        });
});
</script>
</body>
</html>