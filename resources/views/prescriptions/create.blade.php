<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Prescription - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .medicine-dropdown {
            position: absolute;
            z-index: 50;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            max-height: 250px;
            overflow-y: auto;
            width: 100%;
        }
        .medicine-dropdown-item {
            padding: 10px 14px;
            cursor: pointer;
            border-bottom: 1px solid #f3f4f6;
        }
        .medicine-dropdown-item:hover {
            background-color: #eff6ff;
        }
        .medicine-dropdown-item:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6 max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">
            <i class="fas fa-prescription text-green-600"></i> Add Prescription
        </h2>
        <a href="{{ route('medical-records.show', $medicalRecord->id) }}"
           class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 text-sm">
            ← Back to Medical Record
        </a>
    </div>

    <!-- Patient Info Card -->
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6 flex items-center gap-4">
        <div class="bg-blue-100 text-blue-700 font-bold px-4 py-3 rounded-lg text-lg">
            {{ $medicalRecord->patient->patient_id }}
        </div>
        <div>
            <p class="font-bold text-gray-800">{{ $medicalRecord->patient->full_name }}</p>
            <p class="text-sm text-gray-500">Diagnosis: {{ Str::limit($medicalRecord->diagnosis, 60) }}</p>
            <p class="text-xs text-gray-400">Visit Date: {{ $medicalRecord->visit_date }}</p>
        </div>
    </div>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('prescriptions.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="medical_record_id" value="{{ $medicalRecord->id }}">

        <!-- Prescription Info -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-semibold text-gray-700 mb-4">Prescription Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Prescribed Date *</label>
                    <input type="date" name="prescribed_date"
                           value="{{ old('prescribed_date', date('Y-m-d')) }}"
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                    <input type="text" name="notes" value="{{ old('notes') }}"
                           placeholder="Optional notes..."
                           class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
            </div>
        </div>

        <!-- Medicine Items -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-gray-700">
                    💊 Medicines
                    <span class="text-xs text-gray-400 font-normal ml-2">Type to search medicine name</span>
                </h3>
                <button type="button" onclick="addMedicineRow()"
                        class="bg-green-600 text-white px-3 py-1.5 rounded-lg text-sm hover:bg-green-700 flex items-center gap-1">
                    <i class="fas fa-plus"></i> Add Medicine
                </button>
            </div>

            <div id="medicine-list" class="space-y-4">
                <!-- First Row -->
                <div class="medicine-row border border-gray-200 rounded-xl p-4 bg-gray-50" id="med-row-0">
                    <div class="flex justify-between items-center mb-3">
                        <p class="text-sm font-semibold text-gray-600">Medicine #1</p>
                    </div>

                    <!-- Search Box -->
                    <div class="relative mb-3">
                        <label class="block text-xs font-medium text-gray-600 mb-1">Search Medicine *</label>
                        <div class="relative">
                            <input type="text"
                                   class="medicine-search w-full border rounded-lg px-3 py-2 pl-9 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400"
                                   placeholder="Type medicine name, code or category..."
                                   data-row="0"
                                   autocomplete="off">
                            <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                        </div>
                        <div class="medicine-dropdown hidden" id="dropdown-0"></div>
                        <input type="hidden" name="medicines[0][medicine_id]" id="medicine-id-0" required>
                    </div>

                    <!-- Selected Medicine Badge -->
                    <div id="selected-badge-0" class="hidden mb-3">
                        <div class="bg-green-50 border border-green-200 rounded-lg p-3 flex justify-between items-center">
                            <div>
                                <p class="text-sm font-semibold text-green-800" id="selected-name-0"></p>
                                <p class="text-xs text-green-600" id="selected-info-0"></p>
                            </div>
                            <button type="button" onclick="clearMedicine(0)"
                                    class="text-red-400 hover:text-red-600 text-xs">
                                <i class="fas fa-times"></i> Change
                            </button>
                        </div>
                    </div>

                    <!-- Medicine Details -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Quantity *</label>
                            <input type="number" name="medicines[0][quantity]"
                                   placeholder="e.g. 10" min="1" value="1"
                                   class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Dosage *</label>
                            <input type="text" name="medicines[0][dosage]"
                                   placeholder="e.g. 500mg"
                                   class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Frequency *</label>
                            <select name="medicines[0][frequency]"
                                    class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                                <option value="">-- Select --</option>
                                <option value="Once daily">Once daily</option>
                                <option value="Twice daily">Twice daily</option>
                                <option value="3x daily">3x daily</option>
                                <option value="4x daily">4x daily</option>
                                <option value="Every 4 hours">Every 4 hours</option>
                                <option value="Every 6 hours">Every 6 hours</option>
                                <option value="Every 8 hours">Every 8 hours</option>
                                <option value="Every 12 hours">Every 12 hours</option>
                                <option value="As needed (PRN)">As needed (PRN)</option>
                                <option value="Stat (Once only)">Stat (Once only)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Duration *</label>
                            <input type="text" name="medicines[0][duration]"
                                   placeholder="e.g. 7 days"
                                   class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="block text-xs font-medium text-gray-600 mb-1">Instructions</label>
                        <input type="text" name="medicines[0][instructions]"
                               placeholder="e.g. Take after meals, avoid alcohol..."
                               class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>
                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex gap-3">
            <button type="submit"
                    class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 flex items-center gap-2">
                <i class="fas fa-save"></i> Save Prescription
            </button>
            <a href="{{ route('medical-records.show', $medicalRecord->id) }}"
               class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">
                Back
            </a>
        </div>
    </form>
</div>

<script>
let rowCount = 1;

// ============ SEARCH FUNCTION ============
function setupSearch(rowIndex) {
    const searchInput = document.querySelector(`[data-row="${rowIndex}"]`);
    const dropdown = document.getElementById(`dropdown-${rowIndex}`);

    let searchTimeout;

    searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        clearTimeout(searchTimeout);

        if (query.length < 2) {
            dropdown.classList.add('hidden');
            return;
        }

        searchTimeout = setTimeout(() => {
            fetch(`/api/medicines/search?q=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(medicines => {
                    if (medicines.length === 0) {
                        dropdown.innerHTML = `
                            <div class="medicine-dropdown-item text-gray-400 text-sm">
                                <i class="fas fa-exclamation-circle mr-1"></i> No medicines found
                            </div>`;
                    } else {
                        dropdown.innerHTML = medicines.map(med => `
                            <div class="medicine-dropdown-item"
                                 onclick="selectMedicine(${rowIndex}, ${med.id}, '${med.name}', '${med.medicine_code}', '${med.unit}', ${med.price}, ${med.stock_quantity}, '${med.category}')">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">${med.name}</p>
                                        <p class="text-xs text-gray-500">${med.medicine_code} · ${med.category} · ${med.unit}</p>
                                    </div>
                                    <div class="text-right ml-4">
                                        <p class="text-xs font-semibold text-blue-600">RM ${parseFloat(med.price).toFixed(2)}</p>
                                        <p class="text-xs ${med.stock_quantity <= 10 ? 'text-red-500' : 'text-green-600'}">
                                            ${med.stock_quantity} in stock
                                        </p>
                                    </div>
                                </div>
                            </div>
                        `).join('');
                    }
                    dropdown.classList.remove('hidden');
                });
        }, 300);
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });
}

function selectMedicine(rowIndex, id, name, code, unit, price, stock, category) {
    // Set hidden input
    document.getElementById(`medicine-id-${rowIndex}`).value = id;

    // Hide search box
    document.querySelector(`[data-row="${rowIndex}"]`).classList.add('hidden');
    document.getElementById(`dropdown-${rowIndex}`).classList.add('hidden');

    // Show badge
    const badge = document.getElementById(`selected-badge-${rowIndex}`);
    document.getElementById(`selected-name-${rowIndex}`).textContent = name;
    document.getElementById(`selected-info-${rowIndex}`).textContent =
        `${code} · ${category} · ${unit} · RM ${parseFloat(price).toFixed(2)} · ${stock} in stock`;
    badge.classList.remove('hidden');
}

function clearMedicine(rowIndex) {
    document.getElementById(`medicine-id-${rowIndex}`).value = '';
    const searchInput = document.querySelector(`[data-row="${rowIndex}"]`);
    searchInput.value = '';
    searchInput.classList.remove('hidden');
    document.getElementById(`selected-badge-${rowIndex}`).classList.add('hidden');
}

// ============ ADD ROW ============
function addMedicineRow() {
    const index = rowCount;
    const container = document.getElementById('medicine-list');

    const row = `
    <div class="medicine-row border border-gray-200 rounded-xl p-4 bg-gray-50" id="med-row-${index}">
        <div class="flex justify-between items-center mb-3">
            <p class="text-sm font-semibold text-gray-600">Medicine #${index + 1}</p>
            <button type="button" onclick="removeMedicineRow(${index})"
                    class="text-red-500 hover:text-red-700 text-xs flex items-center gap-1">
                <i class="fas fa-trash"></i> Remove
            </button>
        </div>

        <div class="relative mb-3">
            <label class="block text-xs font-medium text-gray-600 mb-1">Search Medicine *</label>
            <div class="relative">
                <input type="text"
                       class="medicine-search w-full border rounded-lg px-3 py-2 pl-9 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400"
                       placeholder="Type medicine name, code or category..."
                       data-row="${index}"
                       autocomplete="off">
                <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
            </div>
            <div class="medicine-dropdown hidden" id="dropdown-${index}"></div>
            <input type="hidden" name="medicines[${index}][medicine_id]" id="medicine-id-${index}" required>
        </div>

        <div id="selected-badge-${index}" class="hidden mb-3">
            <div class="bg-green-50 border border-green-200 rounded-lg p-3 flex justify-between items-center">
                <div>
                    <p class="text-sm font-semibold text-green-800" id="selected-name-${index}"></p>
                    <p class="text-xs text-green-600" id="selected-info-${index}"></p>
                </div>
                <button type="button" onclick="clearMedicine(${index})"
                        class="text-red-400 hover:text-red-600 text-xs">
                    <i class="fas fa-times"></i> Change
                </button>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Quantity *</label>
                <input type="number" name="medicines[${index}][quantity]"
                       placeholder="e.g. 10" min="1" value="1"
                       class="w-full border rounded-lg px-3 py-2 text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Dosage *</label>
                <input type="text" name="medicines[${index}][dosage]"
                       placeholder="e.g. 500mg"
                       class="w-full border rounded-lg px-3 py-2 text-sm" required>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Frequency *</label>
                <select name="medicines[${index}][frequency]" class="w-full border rounded-lg px-3 py-2 text-sm" required>
                    <option value="">-- Select --</option>
                    <option value="Once daily">Once daily</option>
                    <option value="Twice daily">Twice daily</option>
                    <option value="3x daily">3x daily</option>
                    <option value="4x daily">4x daily</option>
                    <option value="Every 4 hours">Every 4 hours</option>
                    <option value="Every 6 hours">Every 6 hours</option>
                    <option value="Every 8 hours">Every 8 hours</option>
                    <option value="Every 12 hours">Every 12 hours</option>
                    <option value="As needed (PRN)">As needed (PRN)</option>
                    <option value="Stat (Once only)">Stat (Once only)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Duration *</label>
                <input type="text" name="medicines[${index}][duration]"
                       placeholder="e.g. 7 days"
                       class="w-full border rounded-lg px-3 py-2 text-sm" required>
            </div>
        </div>

        <div class="mt-3">
            <label class="block text-xs font-medium text-gray-600 mb-1">Instructions</label>
            <input type="text" name="medicines[${index}][instructions]"
                   placeholder="e.g. Take after meals, avoid alcohol..."
                   class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>
    </div>`;

    container.insertAdjacentHTML('beforeend', row);
    setupSearch(index);
    rowCount++;
}

function removeMedicineRow(index) {
    const rows = document.querySelectorAll('.medicine-row');
    if (rows.length <= 1) {
        alert('At least one medicine is required!');
        return;
    }
    document.getElementById(`med-row-${index}`).remove();
}

// Initialize first row search
setupSearch(0);
</script>
</body>
</html>