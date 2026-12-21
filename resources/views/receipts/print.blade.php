<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt {{ $payment->receipt_number }} — HOMEOCARE Pakistan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
<body class="bg-[#F7F5EF] text-[#263632] p-4 sm:p-8">
    <div class="max-w-2xl mx-auto mb-4 no-print">
        <x-portal-nav
            :breadcrumbs="[
                ['label' => 'Dashboard', 'url' => \App\Support\PortalNavigation::dashboardUrlFor(auth()->user())],
                ['label' => 'Payments'],
                ['label' => 'Receipt ' . $payment->receipt_number],
            ]"
        />
    </div>
    <div class="max-w-2xl mx-auto bg-white rounded-3xl p-8 sm:p-10 shadow-sm border border-[#123F3B]/15 space-y-6">
        <div class="flex items-start justify-between border-b border-[#123F3B]/15 pb-6">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#16766D]">HOMEOCARE Pakistan &bull; Official Clinic Receipt</span>
                <h1 class="text-xl font-bold text-[#123F3B] mt-1">{{ $payment->doctor?->clinic_name }}</h1>
                <p class="text-sm font-semibold text-[#16766D]">{{ $payment->doctor?->full_name }}</p>
                <p class="text-xs text-[#263632]/75 mt-1">{{ $payment->doctor?->clinic_address }}, {{ $payment->doctor?->city }}</p>
                <p class="text-xs text-[#263632]/75">{{ $payment->doctor?->phone }}</p>
            </div>
            <div class="text-right text-xs">
                <div class="font-mono font-bold text-[#123F3B]">{{ $payment->receipt_number }}</div>
                <div class="text-[#263632]/70 mt-1">Date: {{ $payment->payment_date->format('M d, Y') }}</div>
                <div class="mt-1">
                    <span class="px-2.5 py-0.5 rounded-full font-semibold {{ $payment->status === 'paid' ? 'bg-[#16766D]/15 text-[#16766D]' : ($payment->status === 'refunded' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800') }}">
                        {{ ucfirst(str_replace('_', ' ', $payment->status)) }}
                    </span>
                </div>
                <button type="button" onclick="window.print()" class="no-print mt-3 px-4 py-2 rounded-xl bg-[#123F3B] text-white font-semibold cursor-pointer">
                    Print Receipt
                </button>
            </div>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-[#F7F5EF]/60 rounded-2xl p-4 text-sm">
            <div>
                <dt class="text-xs text-[#263632]/65">Patient Name</dt>
                <dd class="font-bold text-[#123F3B]">{{ $payment->patient_name }}</dd>
            </div>
            <div>
                <dt class="text-xs text-[#263632]/65">Payment Method</dt>
                <dd class="font-semibold text-[#123F3B]">{{ $payment->payment_method }} @if($payment->transaction_reference) ({{ $payment->transaction_reference }}) @endif</dd>
            </div>
            @if($payment->consultation_id || $payment->appointment_id)
                <div class="sm:col-span-2">
                    <dt class="text-xs text-[#263632]/65">Consultation / Appointment Reference</dt>
                    <dd class="text-xs font-semibold text-[#16766D]">
                        @if($payment->consultation_id) Consultation #{{ $payment->consultation_id }} @endif
                        @if($payment->appointment_id) &bull; Appointment #{{ $payment->appointment_id }} @endif
                    </dd>
                </div>
            @endif
        </dl>

        <table class="w-full text-left border-collapse text-sm">
            <tbody class="divide-y divide-[#123F3B]/10">
                <tr>
                    <td class="py-3 text-[#263632]/80">Total Consultation Fee</td>
                    <td class="py-3 text-right font-semibold text-[#123F3B]">PKR {{ number_format((float) $payment->total_fee, 2) }}</td>
                </tr>
                <tr>
                    <td class="py-3 text-[#263632]/80">Amount Received</td>
                    <td class="py-3 text-right font-bold text-[#16766D]">PKR {{ number_format((float) $payment->amount_paid, 2) }}</td>
                </tr>
                <tr>
                    <td class="py-3 font-bold text-[#123F3B]">Remaining Balance</td>
                    <td class="py-3 text-right font-bold {{ (float) $payment->remaining_balance > 0 ? 'text-amber-700' : 'text-[#123F3B]' }}">
                        PKR {{ number_format((float) $payment->remaining_balance, 2) }}
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="pt-6 border-t border-[#123F3B]/10 flex items-center justify-between text-[11px] text-[#263632]/65">
            <span>HOMEOCARE Pakistan &bull; Find. Connect. Care.</span>
            <span>Computer-generated clinic receipt</span>
        </div>
    </div>
</body>
</html>
