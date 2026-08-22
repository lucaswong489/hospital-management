<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Generate Bill - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .dropdown-item { padding:10px 14px; cursor:pointer; border-bottom:1px solid #f3f4f6; }
        .dropdown-item:hover { background:#eff6ff; }
        .patient-dd { position:absolute; z-index:50; background:white; border:1px solid #e5e7eb; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,.1); max-height:200px; overflow-y:auto; width:100%; }
    </style>
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6 max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">
            <i class="fas fa-file-invoice-dollar text-blue-600"></i> Generate Bill
        </h2>
        <a href="{{ route('billing.index') }}"
           class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 text-sm">← Back</a>
    </div>

    @if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('billing.store') }}" id="bill-form">
        @csrf

        <!-- Step 1: Select Patient -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-4">
            <h3 class="font-semibold text-gray-700 mb-4">
                <span class="bg-blue-600 text-white rounded-full w-6 h-6 inline-flex items-center justify-center text-xs mr-2">1</span>
                Select Patient
            </h3>

            <div class="relative">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                    <input type="text" id="patient-search"
                           placeholder="Search patient name, ID or IC..."
                           autocomplete="off"
                           class="w-full border rounded-lg pl-9 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
                <div id="patient-dropdown" class="patient-dd hidden"></div>
                <input type="hidden" name="patient_id" id="patient-id">
            </div>

            <!-- Selected Patient Info -->
            <div id="patient-info" class="hidden mt-3 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="font-bold text-blue-800" id="patient-name-display"></p>
                        <p class="text-sm text-blue-600" id="patient-detail-display"></p>
                    </div>
                    <button type="button" onclick="clearPatient()"
                            class="text-red-400 hover:text-red-600 text-xs flex items-center gap-1">
                        <i class="fas fa-times"></i> Change Patient
                    </button>
                </div>
            </div>

            <!-- Loading indicator -->
            <div id="loading-prescriptions" class="hidden mt-3 text-sm text-blue-600 flex items-center gap-2">
                <i class="fas fa-spinner fa-spin"></i> Loading patient's prescriptions...
            </div>

            <!-- Prescription Summary -->
            <div id="prescription-summary" class="hidden mt-3 bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex justify-between items-center mb-2">
                    <p class="text-sm font-semibold text-green-700">
                        <i class="fas fa-prescription"></i> Completed Prescriptions Found
                    </p>
                    <button type="button" onclick="addAllMedicines()"
                            class="bg-green-600 text-white px-3 py-1 rounded-lg text-xs hover:bg-green-700">
                        + Add All to Bill
                    </button>
                </div>
                <div id="prescription-list" class="space-y-2 max-h-48 overflow-y-auto"></div>
            </div>

            <!-- No prescriptions notice -->
            <div id="no-prescription" class="hidden mt-3 bg-yellow-50 border border-yellow-200 rounded-lg p-3 text-sm text-yellow-700">
                <i class="fas fa-info-circle"></i> No completed prescriptions found for this patient.
            </div>
        </div>

        <!-- Step 2: Bill Items -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-gray-700">
                    <span class="bg-blue-600 text-white rounded-full w-6 h-6 inline-flex items-center justify-center text-xs mr-2">2</span>
                    Bill Items
                </h3>
                <button type="button" onclick="addItem()"
                        class="bg-green-600 text-white px-3 py-1.5 rounded-lg text-sm hover:bg-green-700 flex items-center gap-1">
                    <i class="fas fa-plus"></i> Add Item
                </button>
            </div>

            <!-- Quick Add Buttons -->
            <div class="flex gap-2 mb-4 flex-wrap">
                <button type="button" onclick="addPreset('Consultation Fee', 'Consultation', 1, 50)"
                        class="bg-blue-50 text-blue-700 px-3 py-1.5 rounded-lg text-xs hover:bg-blue-100 border border-blue-200">
                    + Consultation Fee
                </button>
                <button type="button" onclick="addPreset('Registration Fee', 'Other', 1, 10)"
                        class="bg-purple-50 text-purple-700 px-3 py-1.5 rounded-lg text-xs hover:bg-purple-100 border border-purple-200">
                    + Registration Fee
                </button>
                <button type="button" onclick="addPreset('Lab Test Fee', 'Procedure', 1, 80)"
                        class="bg-green-50 text-green-700 px-3 py-1.5 rounded-lg text-xs hover:bg-green-100 border border-green-200">
                    + Lab Test Fee
                </button>
                <button type="button" onclick="addPreset('X-Ray Fee', 'Procedure', 1, 120)"
                        class="bg-yellow-50 text-yellow-700 px-3 py-1.5 rounded-lg text-xs hover:bg-yellow-100 border border-yellow-200">
                    + X-Ray Fee
                </button>
            </div>

            <!-- Column Headers -->
            <div class="grid grid-cols-12 gap-2 mb-1 px-3 text-xs text-gray-400 font-medium">
                <div class="col-span-4">Description</div>
                <div class="col-span-2">Type</div>
                <div class="col-span-2">Qty</div>
                <div class="col-span-2">Unit Price (RM)</div>
                <div class="col-span-1 text-right">Subtotal</div>
                <div class="col-span-1"></div>
            </div>

            <div id="items-container" class="space-y-2">
                <!-- Default consultation row -->
                <div class="item-row grid grid-cols-12 gap-2 items-center bg-gray-50 p-3 rounded-lg" id="item-0">
                    <div class="col-span-4">
                        <input type="text" name="items[0][description]" value="Consultation Fee"
                               placeholder="Description"
                               class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                    </div>
                    <div class="col-span-2">
                        <select name="items[0][type]" class="w-full border rounded-lg px-2 py-2 text-sm">
                            <option value="Consultation" selected>Consultation</option>
                            <option value="Medicine">Medicine</option>
                            <option value="Procedure">Procedure</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="col-span-2">
                        <input type="number" name="items[0][quantity]" value="1" min="1" step="0.01"
                               placeholder="Qty" onchange="calculateTotal()"
                               class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                    </div>
                    <div class="col-span-2">
                        <input type="number" name="items[0][unit_price]" value="50.00" min="0" step="0.01"
                               placeholder="Price (RM)" onchange="calculateTotal()"
                               class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                    </div>
                    <div class="col-span-1 text-right">
                        <span class="text-sm font-semibold text-gray-700 subtotal">50.00</span>
                    </div>
                    <div class="col-span-1 text-center">
                        <button type="button" onclick="removeItem('item-0')"
                                class="text-red-400 hover:text-red-600">
                            <i class="fas fa-trash text-sm"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Empty state -->
            <div id="empty-items" class="hidden text-center py-6 text-gray-400 text-sm">
                <i class="fas fa-file-invoice text-3xl mb-2 block"></i>
                No items added yet. Use the buttons above to add items.
            </div>
        </div>

        <!-- Step 3: Summary -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-4">
            <h3 class="font-semibold text-gray-700 mb-4">
                <span class="bg-blue-600 text-white rounded-full w-6 h-6 inline-flex items-center justify-center text-xs mr-2">3</span>
                Summary
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Subtotal</span>
                        <span class="font-semibold" id="subtotal-display">RM 50.00</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-500">Discount (RM)</span>
                        <input type="number" name="discount" id="discount" value="0" min="0" step="0.01"
                               onchange="calculateTotal()"
                               class="w-28 border rounded-lg px-2 py-1 text-sm text-right focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>

                        <span class="font-bold text-lg">Grand Total</span>
                        <span class="font-bold text-lg text-blue-600" id="grand-total-display">RM 50.00</span>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                    <textarea name="notes" rows="4" placeholder="Additional notes..."
                              class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400"></textarea>
                </div>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 flex items-center gap-2">
                <i class="fas fa-file-invoice"></i> Generate Bill
            </button>
            <a href="{{ route('billing.index') }}"
               class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">Cancel</a>
        </div>
    </form>
</div>

<script>
let itemCount = 1;
let patientMedicines = []; // store fetched medicines

// ─── Patient Search ───────────────────────────────────────────
let patientTimeout;
document.getElementById('patient-search').addEventListener('input', function() {
    const q = this.value.trim();
    clearTimeout(patientTimeout);
    if (q.length < 2) {
        document.getElementById('patient-dropdown').classList.add('hidden');
        return;
    }
    patientTimeout = setTimeout(() => {
        fetch(`/api/patients/search?q=${encodeURIComponent(q)}`)
            .then(r => r.json())
            .then(patients => {
                const dd = document.getElementById('patient-dropdown');
                if (!patients.length) {
                    dd.innerHTML = `<div class="dropdown-item text-gray-400 text-sm">No patients found</div>`;
                } else {
                    dd.innerHTML = patients.map(p => `
                        <div class="dropdown-item"
                             onclick="selectPatient(${p.id}, '${p.full_name}', '${p.patient_id}', '${p.phone}')">
                            <p class="text-sm font-semibold">${p.full_name}</p>
                            <p class="text-xs text-gray-400">${p.patient_id} · ${p.phone}</p>
                        </div>`).join('');
                }
                dd.classList.remove('hidden');
            });
    }, 300);
});

function selectPatient(id, name, patientId, phone) {
    document.getElementById('patient-id').value = id;
    document.getElementById('patient-search').classList.add('hidden');
    document.getElementById('patient-dropdown').classList.add('hidden');
    document.getElementById('patient-name-display').textContent = name;
    document.getElementById('patient-detail-display').textContent = `${patientId} · ${phone}`;
    document.getElementById('patient-info').classList.remove('hidden');

    // Fetch prescriptions
    fetchPatientPrescriptions(id);
}

function clearPatient() {
    document.getElementById('patient-id').value = '';
    document.getElementById('patient-search').value = '';
    document.getElementById('patient-search').classList.remove('hidden');
    document.getElementById('patient-info').classList.add('hidden');
    document.getElementById('prescription-summary').classList.add('hidden');
    document.getElementById('no-prescription').classList.add('hidden');
    patientMedicines = [];
}

document.addEventListener('click', function(e) {
    if (!document.getElementById('patient-search').contains(e.target)) {
        document.getElementById('patient-dropdown').classList.add('hidden');
    }
});

// ─── Fetch Patient Prescriptions ─────────────────────────────
function fetchPatientPrescriptions(patientId) {
    document.getElementById('loading-prescriptions').classList.remove('hidden');
    document.getElementById('prescription-summary').classList.add('hidden');
    document.getElementById('no-prescription').classList.add('hidden');
    patientMedicines = [];

    fetch(`/api/billing/patient-prescriptions?patient_id=${patientId}`)
        .then(r => r.json())
        .then(data => {
            document.getElementById('loading-prescriptions').classList.add('hidden');

            if (!data.medicines || data.medicines.length === 0) {
                document.getElementById('no-prescription').classList.remove('hidden');
                return;
            }

            patientMedicines = data.medicines;

            // Build prescription list UI
            const listEl = document.getElementById('prescription-list');
            listEl.innerHTML = data.medicines.map((med, idx) => `
                <div class="flex items-center justify-between bg-white rounded-lg p-2 border border-green-100">
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-800">${med.name}</p>
                        <p class="text-xs text-gray-400">
                            Qty: ${med.quantity} ${med.unit} ·
                            RM ${parseFloat(med.price).toFixed(2)} each ·
                            Prescription #${med.prescription_id}
                        </p>
                    </div>
                    <div class="text-right ml-3">
                        <p class="text-sm font-bold text-green-700">RM ${(med.quantity * med.price).toFixed(2)}</p>
                        <button type="button" onclick="addMedicineItem(${idx})"
                                class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded hover:bg-blue-200 mt-1">
                            + Add
                        </button>
                    </div>
                </div>`).join('');

            document.getElementById('prescription-summary').classList.remove('hidden');
        })
        .catch(() => {
            document.getElementById('loading-prescriptions').classList.add('hidden');
            document.getElementById('no-prescription').classList.remove('hidden');
        });
}

function addMedicineItem(idx) {
    const med = patientMedicines[idx];
    addPreset(
        `${med.name} (Prescription #${med.prescription_id})`,
        'Medicine',
        med.quantity,
        med.price
    );
}

function addAllMedicines() {
    patientMedicines.forEach((med, idx) => {
        addMedicineItem(idx);
    });
    document.getElementById('prescription-summary').classList.add('hidden');
    document.getElementById('no-prescription').classList.remove('hidden');
    document.getElementById('no-prescription').innerHTML =
        '<i class="fas fa-check-circle text-green-500"></i> All medicines added to bill!';
}

// ─── Add Item Row ─────────────────────────────────────────────
function addItem() {
    const idx = itemCount;
    const row = `
    <div class="item-row grid grid-cols-12 gap-2 items-center bg-gray-50 p-3 rounded-lg" id="item-${idx}">
        <div class="col-span-4">
            <input type="text" name="items[${idx}][description]" placeholder="Description"
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" required>
        </div>
        <div class="col-span-2">
            <select name="items[${idx}][type]" class="w-full border rounded-lg px-2 py-2 text-sm">
                <option value="Consultation">Consultation</option>
                <option value="Medicine" selected>Medicine</option>
                <option value="Procedure">Procedure</option>
                <option value="Other">Other</option>
            </select>
        </div>
        <div class="col-span-2">
            <input type="number" name="items[${idx}][quantity]" value="1" min="1" step="0.01"
                   onchange="calculateTotal()"
                   class="w-full border rounded-lg px-3 py-2 text-sm" required>
        </div>
        <div class="col-span-2">
            <input type="number" name="items[${idx}][unit_price]" value="0" min="0" step="0.01"
                   onchange="calculateTotal()"
                   class="w-full border rounded-lg px-3 py-2 text-sm" required>
        </div>
        <div class="col-span-1 text-right">
            <span class="text-sm font-semibold text-gray-700 subtotal">0.00</span>
        </div>
        <div class="col-span-1 text-center">
            <button type="button" onclick="removeItem('item-${idx}')" class="text-red-400 hover:text-red-600">
                <i class="fas fa-trash text-sm"></i>
            </button>
        </div>
    </div>`;
    document.getElementById('items-container').insertAdjacentHTML('beforeend', row);
    itemCount++;
    calculateTotal();
}

function addPreset(desc, type, qty, price) {
    const idx = itemCount;
    const subtotal = (qty * price).toFixed(2);
    const row = `
    <div class="item-row grid grid-cols-12 gap-2 items-center bg-gray-50 p-3 rounded-lg" id="item-${idx}">
        <div class="col-span-4">
            <input type="text" name="items[${idx}][description]" value="${desc}"
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" required>
        </div>
        <div class="col-span-2">
            <select name="items[${idx}][type]" class="w-full border rounded-lg px-2 py-2 text-sm">
                <option value="Consultation" ${type==='Consultation'?'selected':''}>Consultation</option>
                <option value="Medicine" ${type==='Medicine'?'selected':''}>Medicine</option>
                <option value="Procedure" ${type==='Procedure'?'selected':''}>Procedure</option>
                <option value="Other" ${type==='Other'?'selected':''}>Other</option>
            </select>
        </div>
        <div class="col-span-2">
            <input type="number" name="items[${idx}][quantity]" value="${qty}" min="1" step="0.01"
                   onchange="calculateTotal()"
                   class="w-full border rounded-lg px-3 py-2 text-sm" required>
        </div>
        <div class="col-span-2">
            <input type="number" name="items[${idx}][unit_price]" value="${price}" min="0" step="0.01"
                   onchange="calculateTotal()"
                   class="w-full border rounded-lg px-3 py-2 text-sm" required>
        </div>
        <div class="col-span-1 text-right">
            <span class="text-sm font-semibold text-gray-700 subtotal">${subtotal}</span>
        </div>
        <div class="col-span-1 text-center">
            <button type="button" onclick="removeItem('item-${idx}')" class="text-red-400 hover:text-red-600">
                <i class="fas fa-trash text-sm"></i>
            </button>
        </div>
    </div>`;
    document.getElementById('items-container').insertAdjacentHTML('beforeend', row);
    itemCount++;
    calculateTotal();
}

function removeItem(id) {
    const rows = document.querySelectorAll('.item-row');
    if (rows.length <= 1) { alert('At least one item is required!'); return; }
    document.getElementById(id).remove();
    calculateTotal();
}

function calculateTotal() {
    let subtotal = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const qty   = parseFloat(row.querySelector('[name*="[quantity]"]')?.value) || 0;
        const price = parseFloat(row.querySelector('[name*="[unit_price]"]')?.value) || 0;
        const sub   = qty * price;
        const subEl = row.querySelector('.subtotal');
        if (subEl) subEl.textContent = sub.toFixed(2);
        subtotal += sub;
    });
    const discount   = parseFloat(document.getElementById('discount')?.value) || 0;
    const grandTotal = subtotal - discount;
    document.getElementById('subtotal-display').textContent   = 'RM ' + subtotal.toFixed(2);
    document.getElementById('grand-total-display').textContent = 'RM ' + grandTotal.toFixed(2);
}

calculateTotal();
</script>
</body>
</html>