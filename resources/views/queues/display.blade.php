<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Queue Display - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta http-equiv="refresh" content="10">
    <style>
        body { font-family: 'Arial', sans-serif; }
        .queue-number { font-size: 5rem; font-weight: 900; line-height: 1; }
        .blink { animation: blink 1s step-start infinite; }
        @keyframes blink { 50% { opacity: 0.3; } }
    </style>
</head>
<body class="bg-gray-900 text-white min-h-screen">

    <!-- Header -->
    <div class="bg-blue-800 px-8 py-4 flex justify-between items-center">
        <div class="flex items-center gap-3">
            <i class="fas fa-hospital text-3xl"></i>
            <div>
                <p class="text-xl font-bold">Hospital Management System</p>
                <p class="text-blue-300 text-sm">Queue Display Board</p>
            </div>
        </div>
        <div class="text-right">
            <p class="text-2xl font-bold" id="current-time"></p>
            <p class="text-blue-300 text-sm">{{ now()->format('l, d F Y') }}</p>
        </div>
    </div>

    <div class="p-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <!-- Now Serving -->
            <div>
                <h2 class="text-xl font-bold text-yellow-400 mb-4 flex items-center gap-2">
                    <i class="fas fa-bullhorn blink"></i> NOW SERVING
                </h2>

                @forelse($currentServing as $serving)
                <div class="bg-green-800 border-2 border-green-400 rounded-2xl p-6 mb-4 text-center">
                    <p class="queue-number text-green-300">{{ $serving->queue_number }}</p>
                    <p class="text-2xl font-bold mt-2">{{ $serving->patient->full_name }}</p>
                    <p class="text-green-300 text-lg mt-1">{{ $serving->status }}</p>
                    @if($serving->doctor)
                    <p class="text-gray-300 mt-2 text-sm">
                        <i class="fas fa-user-md"></i> {{ $serving->doctor->name }}
                    </p>
                    @endif
                </div>
                @empty
                <div class="bg-gray-800 rounded-2xl p-8 text-center text-gray-500">
                    <i class="fas fa-clock text-5xl mb-3 block"></i>
                    <p class="text-xl">No patient being served now</p>
                </div>
                @endforelse

                <!-- Stats -->
                <div class="grid grid-cols-2 gap-4 mt-6">
                    <div class="bg-gray-800 rounded-xl p-4 text-center">
                        <p class="text-4xl font-bold text-yellow-400">{{ $waiting->count() }}</p>
                        <p class="text-gray-400 mt-1">Still Waiting</p>
                    </div>
                    <div class="bg-gray-800 rounded-xl p-4 text-center">
                        <p class="text-4xl font-bold text-green-400">{{ $completed }}</p>
                        <p class="text-gray-400 mt-1">Completed Today</p>
                    </div>
                </div>
            </div>

            <!-- Waiting List -->
            <div>
                <h2 class="text-xl font-bold text-blue-400 mb-4 flex items-center gap-2">
                    <i class="fas fa-list-ol"></i> WAITING LIST
                </h2>

                @forelse($waiting as $queue)
                <div class="bg-gray-800 rounded-xl p-4 mb-3 flex items-center gap-4
                    {{ $queue->priority == 2 ? 'border border-red-500' : '' }}">
                    <div class="w-20 text-center">
                        <p class="text-3xl font-bold
                            {{ $queue->type == 'Emergency' ? 'text-red-400' :
                               ($queue->type == 'Specialist' ? 'text-purple-400' : 'text-blue-400') }}">
                            {{ $queue->queue_number }}
                        </p>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-lg">{{ $queue->patient->full_name }}</p>
                        <p class="text-gray-400 text-sm">
                            {{ $queue->type }}
                            @if($queue->doctor) · {{ $queue->doctor->name }} @endif
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-400">Waiting</p>
                        <p class="text-orange-400 font-semibold text-sm">
                            {{ $queue->getWaitingTime() }} min
                        </p>
                    </div>
                </div>
                @empty
                <div class="bg-gray-800 rounded-xl p-8 text-center text-gray-500">
                    <i class="fas fa-check-circle text-4xl text-green-500 mb-3 block"></i>
                    <p>No patients waiting</p>
                </div>
                @endforelse
            </div>

        </div>
    </div>

    <script>
    // Live clock
    function updateClock() {
        const now = new Date();
        const time = now.toLocaleTimeString('en-MY', {
            hour: '2-digit', minute: '2-digit', second: '2-digit',
            hour12: true
        });
        document.getElementById('current-time').textContent = time;
    }
    setInterval(updateClock, 1000);
    updateClock();
    </script>
</body>
</html>