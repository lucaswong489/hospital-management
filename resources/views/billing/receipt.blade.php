<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt - {{ $billing->bill_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                print-color-adjust: exact;
            }
        }

        body {
            font-family: Arial, sans-serif;
        }
    </style>
</head>
<body class="bg-white p-8 max-w-md mx-auto">

    <!-- Buttons -->
    <div class="no-print mb-4 flex gap-2">
        <button onclick="window.print()"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2">
            <i class="fas fa-print"></i>
            Print Receipt
        </button>

        <a href="{{ route('billing.receipt.pdf', $billing) }}"
           class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2">
            <i class="fas fa-download"></i>
            Download PDF
        </a>

        <a href="{{ route('billing.show', $billing) }}"
           class="bg-gray-400 text-white px-4 py-2 rounded-lg text-sm">
            ← Back
        </a>
    </div>

    <!-- Receipt -->
    <div id="receipt" class="border rounded-xl p-6">

        <!-- Header -->
        <div class="text-center mb-6 pb-4 border-b">
            <div class="text-3xl mb-1">🏥</div>
            <h1 class="text-xl font-bold">Hospital Management System</h1>
            <p class="text-gray-500 text-sm">Official Receipt</p>
        </div>

        <!-- Bill Info -->
        <div class="flex justify-between text-sm mb-4">
            <div>
                <p class="text-gray-400">Receipt No.</p>
                <p class="font-bold text-blue-600">{{ $billing->bill_number }}</p>
            </div>
            <div class="text-right">
                <p class="text-gray-400">Date</p>
                <p class="font-semibold">{{ $billing->created_at->format('d M Y') }}</p>
            </div>
        </div>

        <!-- Patient -->
        <div class="bg-gray-50 rounded-lg p-3 mb-4 text-sm">
            <p class="text-gray-400 text-xs">Patient</p>
            <p class="font-bold">{{ $billing->patient->full_name }}</p>
            <p class="text-gray-500">
                {{ $billing->patient->patient_id }} · {{ $billing->patient->ic_number }}
            </p>
        </div>

        <!-- Items -->
        <table class="w-full text-sm mb-4">
            <thead>
                <tr class="border-b text-gray-500 text-xs">
                    <th class="py-1 text-left">Description</th>
                    <th class="py-1 text-center">Qty</th>
                    <th class="py-1 text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($billing->items as $item)
                <tr class="border-b border-dashed border-gray-200">
                    <td class="py-1.5">
                        <p class="font-medium">{{ $item->description }}</p>
                        <p class="text-xs text-gray-400">
                            {{ $item->type }} · RM {{ number_format($item->unit_price, 2) }} each
                        </p>
                    </td>
                    <td class="py-1.5 text-center">
                        {{ $item->quantity }}
                    </td>
                    <td class="py-1.5 text-right">
                        RM {{ number_format($item->subtotal, 2) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals -->
        <div class="space-y-1 text-sm border-t pt-3">
            <div class="flex justify-between text-gray-500">
                <span>Subtotal</span>
                <span>RM {{ number_format($billing->total_amount, 2) }}</span>
            </div>

            @if($billing->discount > 0)
            <div class="flex justify-between text-red-500">
                <span>Discount</span>
                <span>- RM {{ number_format($billing->discount, 2) }}</span>
            </div>
            @endif

            @if($billing->tax > 0)
            <div class="flex justify-between text-gray-500">
                <span>Tax</span>
                <span>RM {{ number_format($billing->tax, 2) }}</span>
            </div>
            @endif

            <div class="flex justify-between font-bold text-base border-t pt-2 mt-2">
                <span>TOTAL</span>
                <span class="text-blue-600">
                    RM {{ number_format($billing->grand_total, 2) }}
                </span>
            </div>
        </div>

        <!-- Payment Info -->
        @if($billing->payments->count() > 0)
        <div class="mt-4 pt-3 border-t text-sm">
            <p class="text-gray-400 text-xs mb-2">Payment Details</p>

            @foreach($billing->payments as $payment)
            <div class="flex justify-between">
                <span class="text-gray-600">
                    {{ $payment->payment_method }}
                    @if($payment->reference_number)
                        · {{ $payment->reference_number }}
                    @endif
                </span>

                <span class="font-semibold text-green-600">
                    RM {{ number_format($payment->amount_paid, 2) }}
                </span>
            </div>
            @endforeach
        </div>
        @endif

        <!-- Status -->
        <div class="mt-4 text-center">
            @if($billing->status === 'Paid')
                <div class="bg-green-100 text-green-700 rounded-lg py-2 font-bold">
                    ✅ PAID IN FULL
                </div>
            @else
                <div class="bg-yellow-100 text-yellow-700 rounded-lg py-2 font-bold">
                    ⏳ PAYMENT PENDING
                </div>
            @endif
        </div>

        <!-- Footer -->
        <div class="mt-6 pt-4 border-t text-center text-xs text-gray-400">
            <p>Thank you for your visit!</p>
            <p class="mt-1">
                Generated by HMS · {{ $billing->createdBy->name }}
            </p>
        </div>

    </div>

</body>
</html>