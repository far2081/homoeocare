<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescription #{{ $prescription->id }} — HOMEOCARE Pakistan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
<body class="bg-[#F7F5EF] text-[#263632] p-4 sm:p-8">
    <div class="max-w-3xl mx-auto mb-4 no-print">
        <x-portal-nav
            :breadcrumbs="[
                ['label' => 'Dashboard', 'url' => \App\Support\PortalNavigation::dashboardUrlFor(auth()->user())],
                ['label' => 'Prescriptions'],
                ['label' => 'Prescription #' . $prescription->id],
            ]"
        />
    </div>
    <div class="max-w-3xl mx-auto bg-white rounded-3xl p-8 sm:p-10 shadow-sm border border-[#123F3B]/15 space-y-6">
        <div class="flex items-start justify-between border-b border-[#123F3B]/15 pb-6">
            <div>
                <h1 class="text-xl font-bold text-[#123F3B]">{{ $prescription->doctor?->clinic_name }}</h1>
                <p class="text-sm font-semibold text-[#16766D] mt-0.5">{{ $prescription->doctor?->full_name }}</p>
                <p class="text-xs text-[#263632]/75 mt-1">{{ $prescription->doctor?->qualification }} &bull; NCH: {{ $prescription->doctor?->nch_registration_number }}</p>
                <p class="text-xs text-[#263632]/75">{{ $prescription->doctor?->clinic_address }}, {{ $prescription->doctor?->city }}</p>
            </div>
            <div class="text-right text-xs">
                <div class="font-bold text-[#123F3B]">Prescription #{{ $prescription->id }}</div>
                <div class="text-[#263632]/70 mt-1">Date: {{ $prescription->prescription_date->format('M d, Y') }}</div>
                <button type="button" onclick="window.print()" class="no-print mt-3 px-4 py-2 rounded-xl bg-[#123F3B] text-white font-semibold cursor-pointer">
                    Print Prescription
                </button>
            </div>
        </div>

        <div class="bg-[#F7F5EF]/60 rounded-2xl p-4 text-sm flex flex-wrap justify-between gap-2">
            <div><strong>Patient:</strong> {{ $prescription->patient_name }}</div>
            @if($prescription->consultation?->follow_up_date)
                <div><strong>Follow-Up:</strong> {{ $prescription->consultation->follow_up_date->format('M d, Y') }}</div>
            @endif
        </div>

        <div>
            <h2 class="text-xs font-bold uppercase tracking-wider text-[#16766D] mb-3">Rx / Prescribed Remedies</h2>
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-[#123F3B]/15 text-xs uppercase text-[#123F3B]/75">
                        <th class="py-2 pr-4">Medicine / Remedy</th>
                        <th class="py-2 pr-4">Potency / Strength</th>
                        <th class="py-2 pr-4">Dosage</th>
                        <th class="py-2 pr-4">Frequency & Duration</th>
                        <th class="py-2">Instructions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#123F3B]/10">
                    @foreach($prescription->items ?? [] as $item)
                        <tr>
                            <td class="py-3 pr-4 font-semibold text-[#123F3B]">{{ $item['medicine'] ?? '' }}</td>
                            <td class="py-3 pr-4 text-[#263632]/85">{{ !empty($item['potency']) ? $item['potency'] : '—' }}</td>
                            <td class="py-3 pr-4 text-[#263632]/85">{{ $item['dosage'] ?? '—' }}</td>
                            <td class="py-3 pr-4 text-[#263632]/85">
                                {{ trim(($item['frequency'] ?? '') . (!empty($item['duration']) ? ' • ' . $item['duration'] : '')) ?: '—' }}
                            </td>
                            <td class="py-3 text-[#263632]/85">{{ !empty($item['instructions']) ? $item['instructions'] : '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($prescription->notes)
            <div class="p-4 rounded-2xl bg-[#F7F5EF]/60 text-xs text-[#263632]/85">
                <strong>Doctor's Instructions:</strong> {{ $prescription->notes }}
            </div>
        @endif

        <div class="pt-6 border-t border-[#123F3B]/10 flex items-center justify-between text-[11px] text-[#263632]/65">
            <span>Issued via HOMEOCARE Pakistan</span>
            <span>Doctor-controlled prescription record</span>
        </div>
    </div>
</body>
</html>
