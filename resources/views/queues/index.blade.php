<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Queue Management - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta http-equiv="refresh" content="30"> <!-- Auto refresh every 30 seconds -->
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-700">
                <i class="fas fa-list-ol text-blue-600"></i> Queue Management
            </h2>
            <p class="text-sm text-gray-400 mt-1">
                {{ now()->format('l, d F Y') }} · Auto-refreshes every 30 seconds
            </p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('queues.display') }}" target="_blank"
               class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 text-sm flex items-center gap-2">
                <i class="fas fa-tv"></i> Display Board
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

    <!-- Stats Row -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-4 text-center border-t-4 border-yellow-400">
            <p class="text-3xl font-bold text-yellow-600">{{ $stats['waiting'] }}</p>
            <p class="text-xs text-gray-500 mt-1">Waiting</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4 text-center border-t-4 border-blue-400">
            <p class="text-3xl font-bold text-blue-600">{{ $stats['called'] }}</p>
            <p class="text-xs text-gray-500 mt-1">Called</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4 text-center border-t-4 border-purple-400">
            <p class="text-3xl font-bold text-purple-600">{{ $stats['in_consult'] }}</p>
            <p class="text-xs text-gray-500 mt-1">In Consultation</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4 text-center border-t-4 border-green-400">
            <p class="text-3xl font-bold text-green-600">{{ $stats['completed'] }}</p>
            <p class="text-xs text-gray-500 mt-1">Completed</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-4 text-center border-t-4 border-gray-400">
            <p class="text-3xl font-bold text-gray-600">{{ $stats['total'] }}</p>
            <p class="text-xs text-gray-500 mt-1">Total Today</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left: Check-in Form -->
        <div class="lg:col-span-1">

            <!-- Currently Serving -->
            @if($currentServing->count() > 0)
            <div class="bg-green-50 border-2 border-green-400 rounded-xl p-4 mb-4">
                <h3 class="font-bold text-green-700 mb-3 flex items-center gap-2">
                    <i class="fas fa-user-md"></i> Now Serving
                </h3>
                @foreach($currentServing as $serving)
                <div class="bg-white rounded-lg p-3 mb-2 flex items-center justify-between">
                    <div>
                        <p class="text-2xl font-bold text-green-600">{{ $serving->queue_number }}</p>
                        <p class="text-sm font-semibold">{{ $serving->patient->full_name }}</p>
                        <p class="text-xs text-gray-400">{{ $serving->status }}</p>
                    </div>
                    <div class="flex flex-col gap-1">
                        @if($serving->status === 'Called')
                        <form method="POST" action="{{ route('queues.start-consult', $serving) }}">
                            @csrf
                            <button class="bg-purple-100 text-purple-700 px-3 py-1 rounded text-xs hover:bg-purple-200 w-full">
                                Start Consult
                            </button>
                        </form>
                        @endif
                        <form method="POST" action="{{ route('queues.complete', $serving) }}">
                            @csrf
                            <button class="bg-green-100 text-green-700 px-3 py-1 rounded text-xs hover:bg-green-200 w-full">
                                Complete
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            <!-- Call Next Button -->
            <div class="bg-white rounded-xl shadow-sm p-4 mb-4">
                <form method="POST" action="{{ route('queues.call-next') }}">
                    @csrf
                    <select name="doctor_id" class="w-full border rounded-lg px-3 py-2 text-sm mb-3">
                        <option value="">All Doctors</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit"
                            class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 font-bold flex items-center justify-center gap-2">
                        <i class="fas fa-bullhorn"></i> Call Next Patient
                    </button>
                </form>
            </div>

            <!-- Check-in Form -->
            <div class="bg-white rounded-xl shadow-sm p-4">
                <h3 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
                    <i class="fas fa-user-plus text-blue-600"></i> Patient Check-in
                </h3>
                <form method="POST" action="{{ route('queues.checkin') }}" class="space-y-3">
                    @csrf

                    <!-- Patient Search -->
                    <div class="relative">
                        <label class="block text-xs font-medium text-gray-600 mb-1">Patient *</label>
                        <div class="relative">
                            <input type="text" id="patient-search"
                                   placeholder="Search patient name or ID..."
                                   autocomplete="off"
                                   class="w-full border rounded-lg px-3 py-2 pl-8 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <i class="fas fa-search absolute left-2.5 top-2.5 text-gray-400 text-xs"></i>
                        </div>
                        <div id="patient-dropdown"
                             class="medicine-dropdown hidden absolute z-50 w-full bg-white border border-gray-200 rounded-lg shadow-lg mt-1">
                        </div>
                        <input type="hidden" name="patient_id" id="patient-id" required>
                        <div id="selected-patient" class="hidden mt-2 bg-blue-50 border border-blue-200 rounded-lg p-2">
                            <p class="text-sm font-semibold text-blue-800" id="selected-patient-name"></p>
                            <p class="text-xs text-blue-600" id="selected-patient-info"></p>
                            <button type="button" onclick="clearPatient()"
                                    class="text-red-400 text-xs hover:text-red-600 mt-1">
                                <i class="fas fa-times"></i> Change
                            </button>
                        </div>
                    </div>

                    <!-- Queue Type -->
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Queue Type *</label>
                        <select name="type" id="queue-type"
                                class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                            <option value="General">General (A-Series)</option>
                            <option value="Specialist">Specialist (B-Series)</option>
                            <option value="Emergency">Emergency (E-Series) 🚨</option>
                        </select>
                    </div>

                    <!-- Doctor -->
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Assign to Doctor</label>
                        <select name="doctor_id"
                                class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="">-- No specific doctor --</option>
                            @foreach($doctors as $doctor)
                                <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Notes</label>
                        <input type="text" name="notes" placeholder="e.g. Follow-up, walk-in..."
                               class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>

                    <button type="submit"
                            class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 text-sm font-semibold flex items-center justify-center gap-2">
                        <i class="fas fa-sign-in-alt"></i> Check In Patient
                    </button>
                </form>
            </div>

        </div>

        <!-- Right: Queue List -->
        <div class="lg:col-span-2">

            <!-- Filters -->
            <form method="GET" action="{{ route('queues.index') }}" class="flex gap-2 mb-4 flex-wrap">
                <select name="status" class="border rounded-lg px-3 py-2 text-sm flex-1">
                    <option value="">All Status</option>
                    @foreach(['Waiting','Called','In Consultation','Completed','Skipped'] as $s)
                        <option value="{{ $s }}" {{ $status == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
                <select name="type" class="border rounded-lg px-3 py-2 text-sm flex-1">
                    <option value="">All Types</option>
                    @foreach(['General','Specialist','Emergency'] as $t)
                        <option value="{{ $t }}" {{ $type == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
                <button class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">Filter</button>
                <a href="{{ route('queues.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded-lg text-sm">Clear</a>
            </form>

            <!-- Queue Table -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-blue-700 text-white">
                        <tr>
                            <th class="px-4 py-3 text-left">Queue #</th>
                            <th class="px-4 py-3 text-left">Patient</th>
                            <th class="px-4 py-3 text-left">Type</th>
                            <th class="px-4 py-3 text-left">Doctor</th>
                            <th class="px-4 py-3 text-left">Check-in</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($queues as $queue)
                        @php
                            $rowBg = '';
                            if ($queue->priority == 2) $rowBg = 'bg-red-50';
                            elseif ($queue->status == 'Called') $rowBg = 'bg-blue-50';
                            elseif ($queue->status == 'In Consultation') $rowBg = 'bg-purple-50';
                            elseif ($queue->status == 'Completed') $rowBg = 'bg-green-50';
                        @endphp
                        <tr class="{{ $rowBg }} hover:opacity-90">
                            <td class="px-4 py-3">
                                <p class="text-xl font-bold
                                    {{ $queue->type == 'Emergency' ? 'text-red-600' : 'text-blue-600' }}">
                                    {{ $queue->queue_number }}
                                </p>
                                @if($queue->priority == 2)
                                    <span class="text-xs bg-red-100 text-red-600 px-1 rounded">🚨 Emergency</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-semibold">{{ $queue->patient->full_name }}</p>
                                <p class="text-xs text-gray-400">{{ $queue->patient->patient_id }}</p>
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $typeColors = [
                                        'General'    => 'bg-blue-100 text-blue-700',
                                        'Specialist' => 'bg-purple-100 text-purple-700',
                                        'Emergency'  => 'bg-red-100 text-red-700',
                                    ];
                                @endphp
                                <span class="px-2 py-0.5 rounded-full text-xs {{ $typeColors[$queue->type] }}">
                                    {{ $queue->type }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-600">
                                {{ $queue->doctor?->name ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-600">
                                {{ $queue->check_in_time ? \Carbon\Carbon::parse($queue->check_in_time)->format('H:i') : '-' }}
                                @if($queue->status === 'Waiting' && $queue->check_in_time)
                                    <p class="text-orange-500">
                                        {{ $queue->getWaitingTime() }} min
                                    </p>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $statusColors = [
                                        'Waiting'         => 'bg-yellow-100 text-yellow-700',
                                        'Called'          => 'bg-blue-100 text-blue-700',
                                        'In Consultation' => 'bg-purple-100 text-purple-700',
                                        'Completed'       => 'bg-green-100 text-green-700',
                                        'Skipped'         => 'bg-gray-100 text-gray-500',
                                    ];
                                @endphp
                                <span class="px-2 py-1 rounded-full text-xs {{ $statusColors[$queue->status] }}">
                                    {{ $queue->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-1 flex-wrap">
                                    @if($queue->status === 'Waiting')
                                    <form method="POST" action="{{ route('queues.call', $queue) }}">
                                        @csrf
                                        <button class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs hover:bg-blue-200">
                                            <i class="fas fa-bullhorn"></i> Call
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('queues.skip', $queue) }}"
                                          onsubmit="return confirm('Skip this patient?')">
                                        @csrf
                                        <button class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-xs hover:bg-gray-200">
                                            Skip
                                        </button>
                                    </form>
                                    @elseif($queue->status === 'Called')
                                    <form method="POST" action="{{ route('queues.start-consult', $queue) }}">
                                        @csrf
                                        <button class="bg-purple-100 text-purple-700 px-2 py-1 rounded text-xs hover:bg-purple-200">
                                            Start
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('queues.complete', $queue) }}">
                                        @csrf
                                        <button class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs hover:bg-green-200">
                                            Done
                                        </button>
                                    </form>
                                    @elseif($queue->status === 'In Consultation')
                                    <form method="POST" action="{{ route('queues.complete', $queue) }}">
                                        @csrf
                                        <button class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs hover:bg-green-200">
                                            <i class="fas fa-check"></i> Complete
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-gray-400">
                                <i class="fas fa-inbox text-3xl mb-2 block"></i>
                                No patients in queue today.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
// Patient search autocomplete
let patientSearchTimeout;
const patientSearch = document.getElementById('patient-search');
const patientDropdown = document.getElementById('patient-dropdown');

patientSearch.addEventListener('input', function() {
    const query = this.value.trim();
    clearTimeout(patientSearchTimeout);

    if (query.length < 2) {
        patientDropdown.classList.add('hidden');
        return;
    }

    patientSearchTimeout = setTimeout(() => {
        fetch(`/api/patients/search?q=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(patients => {
                if (patients.length === 0) {
                    patientDropdown.innerHTML = `
                        <div class="p-3 text-gray-400 text-sm">No patients found</div>`;
                } else {
                    patientDropdown.innerHTML = patients.map(p => `
                        <div class="p-3 cursor-pointer hover:bg-blue-50 border-b last:border-0"
                             onclick="selectPatient(${p.id}, '${p.full_name}', '${p.patient_id}', '${p.phone}')">
                            <p class="text-sm font-semibold">${p.full_name}</p>
                            <p class="text-xs text-gray-400">${p.patient_id} · ${p.phone}</p>
                        </div>
                    `).join('');
                }
                patientDropdown.classList.remove('hidden');
            });
    }, 300);
});

function selectPatient(id, name, patientId, phone) {
    document.getElementById('patient-id').value = id;
    patientSearch.classList.add('hidden');
    patientDropdown.classList.add('hidden');

    const selected = document.getElementById('selected-patient');
    document.getElementById('selected-patient-name').textContent = name;
    document.getElementById('selected-patient-info').textContent = `${patientId} · ${phone}`;
    selected.classList.remove('hidden');
}

function clearPatient() {
    document.getElementById('patient-id').value = '';
    patientSearch.value = '';
    patientSearch.classList.remove('hidden');
    document.getElementById('selected-patient').classList.add('hidden');
}

document.addEventListener('click', function(e) {
    if (!patientSearch.contains(e.target) && !patientDropdown.contains(e.target)) {
        patientDropdown.classList.add('hidden');
    }
});
</script>
</body>
</html>