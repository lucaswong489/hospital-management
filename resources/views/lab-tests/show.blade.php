<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab Test Result - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6 max-w-4xl mx-auto">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-700">
            <i class="fas fa-flask text-blue-600"></i>
            {{ $labTest->test_name }}
        </h2>
        <div class="flex gap-2">
            <a href="{{ route('lab-tests.index') }}"
               class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 text-sm">← Back</a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Info Card -->
    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div>
                <p class="text-xs text-gray-400">Patient</p>
                <p class="font-bold">{{ $labTest->patient->full_name }}</p>
                <p class="text-xs text-blue-600">{{ $labTest->patient->patient_id }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400">Test Type</p>
                <p class="font-semibold">{{ $labTest->test_type }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400">Requested By</p>
                <p class="font-semibold">{{ $labTest->requestedBy->name }}</p>
                <p class="text-xs text-gray-400">{{ $labTest->requested_date }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-400">Status</p>
                @php
                    $statusColors = [
                        'Pending'    => 'bg-yellow-100 text-yellow-700',
                        'Processing' => 'bg-blue-100 text-blue-700',
                        'Completed'  => 'bg-green-100 text-green-700',
                        'Cancelled'  => 'bg-red-100 text-red-700',
                    ];
                @endphp
                <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $statusColors[$labTest->status] }}">
                    {{ $labTest->status }}
                </span>
            </div>
        </div>

        @if($labTest->clinical_notes)
        <div class="mt-4 pt-4 border-t">
            <p class="text-xs text-gray-400">Clinical Notes</p>
            <p class="text-gray-700 mt-1">{{ $labTest->clinical_notes }}</p>
        </div>
        @endif

        @if($labTest->processedBy)
        <div class="mt-3 text-xs text-gray-400">
            Processed by {{ $labTest->processedBy->name }} on {{ $labTest->completed_date }}
        </div>
        @endif
    </div>

    <!-- Results Section -->
    @if($labTest->status === 'Completed')
    <!-- Show Results -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
            <i class="fas fa-chart-bar text-green-600"></i> Test Results
        </h3>
        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left">Parameter</th>
                    <th class="px-4 py-2 text-left">Result</th>
                    <th class="px-4 py-2 text-left">Unit</th>
                    <th class="px-4 py-2 text-left">Reference Range</th>
                    <th class="px-4 py-2 text-left">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($labTest->results as $result)
                <tr class="{{ $result->status !== 'Normal' ? 'bg-red-50' : '' }} hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium">{{ $result->parameter }}</td>
                    <td class="px-4 py-3 font-bold
                        {{ $result->status === 'High' ? 'text-red-600' : '' }}
                        {{ $result->status === 'Low' ? 'text-blue-600' : '' }}
                        {{ $result->status === 'Critical' ? 'text-red-800' : '' }}">
                        {{ $result->value ?: '-' }}
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $result->unit ?: '-' }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $result->reference_range ?: '-' }}</td>
                    <td class="px-4 py-3">
                        @php
                            $resColors = [
                                'Normal'   => 'bg-green-100 text-green-700',
                                'High'     => 'bg-red-100 text-red-700',
                                'Low'      => 'bg-blue-100 text-blue-700',
                                'Critical' => 'bg-red-200 text-red-900 font-bold',
                            ];
                        @endphp
                        <span class="px-2 py-0.5 rounded-full text-xs {{ $resColors[$result->status] }}">
                            {{ $result->status }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @else
    <!-- Fill Results Form (Nurse) -->
    @if(auth()->user()->hasRole('Nurse') || auth()->user()->hasRole('Admin'))
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
            <i class="fas fa-edit text-blue-600"></i> Fill In Results
        </h3>

        <form method="POST" action="{{ route('lab-tests.fill-results', $labTest) }}">
            @csrf

            <table class="w-full text-sm mb-4">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left">Parameter</th>
                        <th class="px-4 py-2 text-left">Value</th>
                        <th class="px-4 py-2 text-left">Unit</th>
                        <th class="px-4 py-2 text-left">Reference Range</th>
                        <th class="px-4 py-2 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @if($labTest->results->count() > 0)
                        @foreach($labTest->results as $result)
                        <tr>
                            <td class="px-4 py-2 font-medium">{{ $result->parameter }}</td>
                            <td class="px-4 py-2">
                                <input type="text" name="results[{{ $result->id }}][value]"
                                       value="{{ $result->value }}"
                                       placeholder="Enter value"
                                       class="w-24 border rounded px-2 py-1 text-sm">
                            </td>
                            <td class="px-4 py-2 text-gray-500">{{ $result->unit ?: '-' }}</td>
                            <td class="px-4 py-2 text-gray-500">{{ $result->reference_range ?: '-' }}</td>
                            <td class="px-4 py-2">
                                <select name="results[{{ $result->id }}][status]"
                                        class="border rounded px-2 py-1 text-sm">
                                    @foreach(['Normal','High','Low','Critical'] as $s)
                                        <option value="{{ $s }}" {{ $result->status == $s ? 'selected' : '' }}>
                                            {{ $s }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>
                        @endforeach
                    @else
                        <!-- Manual entry for tests without default parameters -->
                        <tr>
                            <td colspan="5" class="px-4 py-4 text-center text-gray-400 text-sm">
                                No default parameters. Add results below.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>

            <!-- Extra Parameters -->
            <div class="border-t pt-4 mb-4">
                <p class="text-sm font-semibold text-gray-600 mb-3">
                    + Add Additional Parameters
                </p>
                <div id="extra-params">
                    <div class="extra-row grid grid-cols-5 gap-2 mb-2">
                        <input type="text" name="extra_params[0][parameter]"
                               placeholder="Parameter name"
                               class="border rounded px-2 py-1 text-sm col-span-1">
                        <input type="text" name="extra_params[0][value]"
                               placeholder="Value"
                               class="border rounded px-2 py-1 text-sm">
                        <input type="text" name="extra_params[0][unit]"
                               placeholder="Unit"
                               class="border rounded px-2 py-1 text-sm">
                        <input type="text" name="extra_params[0][reference_range]"
                               placeholder="Ref range"
                               class="border rounded px-2 py-1 text-sm">
                        <select name="extra_params[0][status]" class="border rounded px-2 py-1 text-sm">
                            @foreach(['Normal','High','Low','Critical'] as $s)
                                <option value="{{ $s }}">{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button type="button" onclick="addExtraRow()"
                        class="text-blue-600 text-xs hover:underline mt-1">
                    + Add more
                </button>
            </div>

            <button type="submit"
                    class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 flex items-center gap-2">
                <i class="fas fa-save"></i> Save Results & Mark Completed
            </button>
        </form>
    </div>
    @else
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 text-center">
        <i class="fas fa-clock text-yellow-500 text-3xl mb-2"></i>
        <p class="font-semibold text-yellow-700">Waiting for lab results</p>
        <p class="text-sm text-yellow-600">Nurse will fill in the results.</p>
    </div>
    @endif
    @endif

</div>

<script>
let extraCount = 1;
function addExtraRow() {
    const container = document.getElementById('extra-params');
    const row = `
    <div class="extra-row grid grid-cols-5 gap-2 mb-2">
        <input type="text" name="extra_params[${extraCount}][parameter]"
               placeholder="Parameter name" class="border rounded px-2 py-1 text-sm">
        <input type="text" name="extra_params[${extraCount}][value]"
               placeholder="Value" class="border rounded px-2 py-1 text-sm">
        <input type="text" name="extra_params[${extraCount}][unit]"
               placeholder="Unit" class="border rounded px-2 py-1 text-sm">
        <input type="text" name="extra_params[${extraCount}][reference_range]"
               placeholder="Ref range" class="border rounded px-2 py-1 text-sm">
        <select name="extra_params[${extraCount}][status]" class="border rounded px-2 py-1 text-sm">
            <option>Normal</option>
            <option>High</option>
            <option>Low</option>
            <option>Critical</option>
        </select>
    </div>`;
    container.insertAdjacentHTML('beforeend', row);
    extraCount++;
}
</script>
</body>
</html>