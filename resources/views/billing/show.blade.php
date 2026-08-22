<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bill Details - HMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
@include('layouts.navbar')

<div class="p-6 max-w-4xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-700">
                Bill — {{ $billing->bill_number }}
            </h2>
            <p class="text-sm text-gray-400">Generated on {{ $billing->created_at->format('d M Y, H:i') }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('billing.receipt', $billing) }}" target="_blank"
               class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 text-sm flex items-center gap-2">
                <i class="fas fa-print"></i> Print Receipt
            </a>
            @if($billing->status === 'Unpaid')
            <form method="POST" action="{{ route('billing.cancel', $billing) }}"
                  onsubmit="return confirm('Cancel this bill?')">
                @csrf
                <button class="bg-red-100 text-red-700 px-4 py-2 rounded-lg hover:bg-red-200 text-sm">
                    Cancel Bill
                </button>
            </form>
            @endif
            <a href="{{ route('billing.index') }}"
               class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 text-sm">← Back</a>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 flex items-center gap-2">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left: Bill Details -->
        <div class="lg:col-span-2 space-y-4">

            <!-- Patient Info -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-gray-700 mb-3">Patient Information</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-400">Name</p>
                        <p class="font-semibold">{{ $billing->patient->full_name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Patient ID</p>
                        <p class="font-semibold text-blue-600">{{ $billing->patient->patient_id }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400">IC Number</p>
                        <p class="font-semibold">{{ $billing->patient->ic_number }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400">Phone</p>
                        <p class="font-semibold">{{ $billing->patient->phone }}</p>
                    </div>
                </div>
            </div>

            <!-- Bill Items -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-gray-700 mb-3">Bill Items</h3>
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-3 py-2 text-left text-gray-500">Description</th>
                            <th class="px-3 py-2 text-left text-gray-500">Type</th>
                            <th class="px-3 py-2 text-center text-gray-500">Qty</th>
                            <th class="px-3 py-2 text-right text-gray-500">Unit Price</th>
                            <th class="px-3 py-2 text-right text-gray-500">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($billing->items as $item)
                        <tr>
                            <td class="px-3 py-2 font-medium">{{ $item->description }}</td>
                            <td class="px-3 py-2">
                                @php
                                    $typeColors = ['Consultation'=>'bg-blue-100 text-blue-700','Medicine'=>'bg-green-100 text-green-700','Procedure'=>'bg-purple-100 text-purple-700','Other'=>'bg-gray-100 text-gray-600'];
                                @endphp
                                <span class="px-2 py-0.5 rounded-full text-xs {{ $typeColors[$item->type] ?? '' }}">
                                    {{ $item->type }}
                                </span>
                            </td>
                            <td class="px-3 py-2 text-center">{{ $item->quantity }}</td>
                            <td class="px-3 py-2 text-right">RM {{ number_format($item->unit_price, 2) }}</td>
                            <td class="px-3 py-2 text-right font-semibold">RM {{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="border-t-2 border-gray-200">
                        <tr>
                            <td colspan="4" class="px-3 py-2 text-right text-gray-500">Subtotal</td>
                            <td class="px-3 py-2 text-right">RM {{ number_format($billing->total_amount, 2) }}</td>
                        </tr>
                        @if($billing->discount > 0)
                        <tr>
                            <td colspan="4" class="px-3 py-2 text-right text-red-500">Discount</td>
                            <td class="px-3 py-2 text-right text-red-500">- RM {{ number_format($billing->discount, 2) }}</td>
                        </tr>
                        @endif
                        @if($billing->tax > 0)
                        <tr>
                            <td colspan="4" class="px-3 py-2 text-right text-gray-500">Tax</td>
                            <td class="px-3 py-2 text-right">RM {{ number_format($billing->tax, 2) }}</td>
                        </tr>
                        @endif
                        <tr class="bg-blue-50">
                            <td colspan="4" class="px-3 py-2 text-right font-bold text-lg">Grand Total</td>
                            <td class="px-3 py-2 text-right font-bold text-lg text-blue-600">
                                RM {{ number_format($billing->grand_total, 2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>

                @if($billing->notes)
                <div class="mt-3 pt-3 border-t text-sm text-gray-500">
                    <span class="font-medium">Notes:</span> {{ $billing->notes }}
                </div>
                @endif
            </div>

            <!-- Payment History -->
            @if($billing->payments->count() > 0)
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-gray-700 mb-3">Payment History</h3>
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left">Date</th>
                            <th class="px-3 py-2 text-left">Method</th>
                            <th class="px-3 py-2 text-left">Reference</th>
                            <th class="px-3 py-2 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($billing->payments as $payment)
                        <tr>
                            <td class="px-3 py-2">{{ $payment->paid_at->format('d/m/Y H:i') }}</td>
                            <td class="px-3 py-2">
                                <span class="px-2 py-0.5 rounded-full text-xs bg-blue-100 text-blue-700">
                                    {{ $payment->payment_method }}
                                </span>
                            </td>
                            <td class="px-3 py-2 text-gray-500">{{ $payment->reference_number ?? '-' }}</td>
                            <td class="px-3 py-2 text-right font-semibold text-green-600">
                                RM {{ number_format($payment->amount_paid, 2) }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>

        <!-- Right: Status & Payment -->
        <div class="space-y-4">

            <!-- Status Card -->
            <div class="bg-white rounded-xl shadow-sm p-6 text-center">
                @php
                    $statusColors = ['Unpaid'=>'text-yellow-600 bg-yellow-50','Paid'=>'text-green-600 bg-green-50','Cancelled'=>'text-red-600 bg-red-50'];
                    $statusIcons  = ['Unpaid'=>'fa-clock','Paid'=>'fa-check-circle','Cancelled'=>'fa-times-circle'];
                @endphp
                <div class="w-16 h-16 rounded-full {{ explode(' ', $statusColors[$billing->status])[1] }} flex items-center justify-center mx-auto mb-3">
                    <i class="fas {{ $statusIcons[$billing->status] }} text-2xl {{ explode(' ', $statusColors[$billing->status])[0] }}"></i>
                </div>
                <p class="font-bold text-lg {{ explode(' ', $statusColors[$billing->status])[0] }}">
                    {{ $billing->status }}
                </p>
                <p class="text-2xl font-bold text-gray-800 mt-2">
                    RM {{ number_format($billing->grand_total, 2) }}
                </p>
                @if($billing->payments->count() > 0)
                @php $totalPaid = $billing->payments->sum('amount_paid'); @endphp
                <p class="text-sm text-gray-400 mt-1">
                    Paid: RM {{ number_format($totalPaid, 2) }}
                </p>
                @if($totalPaid < $billing->grand_total)
                <p class="text-sm text-red-500 font-semibold mt-1">
                    Balance: RM {{ number_format($billing->grand_total - $totalPaid, 2) }}
                </p>
                @endif
                @endif
            </div>

            <!-- Process Payment -->
            @if($billing->status === 'Unpaid')
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="font-semibold text-gray-700 mb-4">
                    <i class="fas fa-credit-card text-blue-600"></i> Process Payment
                </h3>
                <form method="POST" action="{{ route('billing.payment', $billing) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Amount (RM) *</label>
                        <input type="number" name="amount_paid"
                               value="{{ number_format($billing->grand_total - $billing->payments->sum('amount_paid'), 2, '.', '') }}"
                               min="0" step="0.01"
                               class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method *</label>
                        <select name="payment_method" class="w-full border rounded-lg px-3 py-2 text-sm" required>
                            <option value="Cash">💵 Cash</option>
                            <option value="Card">💳 Card</option>
                            <option value="Online">📱 Online Transfer</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Reference No.</label>
                        <input type="text" name="reference_number" placeholder="e.g. TXN123456"
                               class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>
                    <button type="submit"
                            class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 font-semibold flex items-center justify-center gap-2">
                        <i class="fas fa-check"></i> Confirm Payment
                    </button>
                </form>
            </div>
            @endif

            <!-- Bill Meta -->
            <div class="bg-white rounded-xl shadow-sm p-4 text-xs text-gray-400 space-y-1">
                <p><span class="font-medium text-gray-600">Bill No:</span> {{ $billing->bill_number }}</p>
                <p><span class="font-medium text-gray-600">Created by:</span> {{ $billing->createdBy->name }}</p>
                <p><span class="font-medium text-gray-600">Date:</span> {{ $billing->created_at->format('d/m/Y H:i') }}</p>
                @if($billing->appointment)
                <p><span class="font-medium text-gray-600">Appointment:</span> {{ $billing->appointment->appointment_date }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
</body>
</html>