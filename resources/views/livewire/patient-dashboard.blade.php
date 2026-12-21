<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    @php
        $ptTabLabels = [
            'appointments' => 'Appointments',
            'history' => 'Appointment History',
            'clinical' => 'Consultations & Prescriptions',
            'payments' => 'Payments & Receipts',
            'complaints' => 'Complaints',
            'notifications' => 'Notifications',
            'profile' => 'My Profile',
            'settings' => 'Account Settings',
        ];
        $ptCrumbs = [
            ['label' => 'Dashboard', 'wireClick' => "\$set('activeTab', 'appointments')"],
            ['label' => $ptTabLabels[$activeTab] ?? ucfirst($activeTab), 'wireClick' => "\$set('activeTab', '{$activeTab}')"],
        ];
        if ($selectedAppointment) {
            $ptCrumbs[] = ['label' => 'Appointment Details'];
        }
    @endphp
    <x-portal-nav
        :breadcrumbs="$ptCrumbs"
        :showBack="$activeTab !== 'appointments' || $selectedAppointment !== null"
        :backWireClick="$selectedAppointment ? 'closeModal' : '\$set(\'activeTab\', \'appointments\')'"
        dashboardWireClick="$set('activeTab', 'appointments')"
    />

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-semibold uppercase tracking-widest text-[#16766D]">Patient Portal</span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#123F3B]">Welcome, {{ auth()->user()->name }}</h1>
            <p class="text-xs text-[#263632]/70 mt-1">Manage your homeopathic appointments, history, and account details.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('doctors.index') }}" class="px-4 py-2 rounded-xl border border-[#123F3B]/20 text-xs font-semibold text-[#123F3B] hover:bg-white">
                + Book New Appointment
            </a>
            <button type="button" wire:click="logout" class="px-4 py-2 rounded-xl bg-[#123F3B] text-white text-xs font-semibold hover:bg-[#16766D] cursor-pointer">
                Sign Out
            </button>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-[#123F3B]/10 shadow-sm">
            <span class="text-xs text-[#263632]/65">Total Appointments</span>
            <p class="text-2xl font-bold text-[#123F3B] mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-[#16766D]/25 shadow-sm">
            <span class="text-xs text-[#16766D]">Upcoming</span>
            <p class="text-2xl font-bold text-[#16766D] mt-1">{{ $stats['upcoming'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-amber-200 shadow-sm">
            <span class="text-xs text-amber-800">Pending</span>
            <p class="text-2xl font-bold text-amber-700 mt-1">{{ $stats['pending'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-[#16766D]/25 shadow-sm">
            <span class="text-xs text-[#16766D]">Confirmed</span>
            <p class="text-2xl font-bold text-[#16766D] mt-1">{{ $stats['confirmed'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-red-200 shadow-sm">
            <span class="text-xs text-red-700">Cancelled</span>
            <p class="text-2xl font-bold text-red-700 mt-1">{{ $stats['cancelled'] }}</p>
        </div>
    </div>

    {{-- Flash / Error Banners --}}
    @if($flashMessage)
        <div class="bg-[#16766D]/10 border border-[#16766D]/30 text-[#123F3B] px-4 py-3 rounded-xl text-sm font-medium flex items-center justify-between">
            <span>{{ $flashMessage }}</span>
            <button type="button" wire:click="$set('flashMessage', '')" class="text-xs font-semibold underline cursor-pointer">Dismiss</button>
        </div>
    @endif
    @if($errorMessage)
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm font-medium flex items-center justify-between">
            <span>{{ $errorMessage }}</span>
            <button type="button" wire:click="$set('errorMessage', '')" class="text-xs font-semibold underline cursor-pointer">Dismiss</button>
        </div>
    @endif

    {{-- Navigation Tabs --}}
    <div class="flex flex-wrap gap-2 border-b border-[#123F3B]/10 pb-3">
        <button type="button" wire:click="$set('activeTab', 'appointments')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'appointments' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
            My Appointments
        </button>
        <button type="button" wire:click="$set('activeTab', 'history')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'history' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
            Appointment History
        </button>
        <button type="button" wire:click="$set('activeTab', 'clinical')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'clinical' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
            Consultations & Prescriptions ({{ $myPrescriptions->count() }})
        </button>
        <button type="button" wire:click="$set('activeTab', 'payments')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'payments' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
            Payments & Receipts ({{ $myPayments->count() }})
        </button>
        <button type="button" wire:click="$set('activeTab', 'complaints')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'complaints' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
            Complaints ({{ $myComplaints->count() }})
        </button>
        <button type="button" wire:click="$set('activeTab', 'notifications')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'notifications' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
            Notifications ({{ $patientNotifications->count() }})
        </button>
        <button type="button" wire:click="$set('activeTab', 'profile')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'profile' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
            My Profile
        </button>
        <button type="button" wire:click="$set('activeTab', 'settings')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'settings' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
            Account Settings
        </button>
    </div>

    @if($activeTab === 'appointments' || $activeTab === 'history')
        @if($activeTab === 'appointments')
            <div class="flex flex-wrap gap-2">
                @foreach(['all' => 'All', 'requested' => 'Pending', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled'] as $key => $label)
                    <button type="button" wire:click="$set('statusFilter', '{{ $key }}')" class="px-3.5 py-1.5 rounded-xl text-xs font-semibold cursor-pointer {{ $statusFilter === $key ? 'bg-[#16766D] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-[#123F3B]/10 shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#123F3B]/10 bg-[#F7F5EF]/70 text-[11px] font-semibold uppercase tracking-wider text-[#123F3B]/75">
                        <th class="py-3.5 px-4">Doctor & Clinic</th>
                        <th class="py-3.5 px-4">Date & Time</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#123F3B]/10 text-sm">
                    @forelse($appointments as $appt)
                        <tr class="hover:bg-[#F7F5EF]/40">
                            <td class="py-4 px-4">
                                <div class="font-semibold text-[#123F3B]">{{ $appt->doctor?->full_name ?? 'Practitioner' }}</div>
                                <div class="text-xs text-[#263632]/70">
                                    {{ $appt->branch ? $appt->branch->name . ' (' . $appt->branch->city . ')' : ($appt->doctor?->clinic_name . ' • ' . $appt->doctor?->city) }}
                                </div>
                            </td>
                            <td class="py-4 px-4 text-xs">
                                <div class="font-semibold text-[#123F3B]">{{ $appt->preferred_date->format('M d, Y') }}</div>
                                <div class="text-[#263632]/70">{{ $appt->preferred_time ?: '—' }}</div>
                            </td>
                            <td class="py-4 px-4">
                                @if($appt->status === 'confirmed')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#16766D]/15 text-[#16766D]">Confirmed</span>
                                @elseif($appt->status === 'completed')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#123F3B]/15 text-[#123F3B]">Completed</span>
                                @elseif($appt->status === 'cancelled')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Cancelled</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Pending</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right">
                                <div class="inline-flex flex-wrap justify-end gap-1.5">
                                    <button type="button" wire:click="viewAppointment({{ $appt->id }})" class="px-3 py-1.5 rounded-lg border border-[#123F3B]/20 text-xs font-semibold text-[#123F3B] hover:bg-[#F7F5EF] cursor-pointer">
                                        Details
                                    </button>
                                    @if($this->canReview($appt))
                                        <button type="button" wire:click="openReviewModal({{ $appt->id }})" class="px-3 py-1.5 rounded-lg bg-[#C5A66A] text-[#123F3B] text-xs font-semibold hover:bg-[#d3b67c] cursor-pointer">
                                            Leave Review
                                        </button>
                                    @elseif($appt->review)
                                        <span class="px-2.5 py-1.5 rounded-lg bg-[#F7F5EF] text-[#123F3B] text-[11px] font-semibold">
                                            Reviewed ({{ ucfirst($appt->review->status) }})
                                        </span>
                                    @endif
                                    @if($this->canCancel($appt))
                                        <button type="button" wire:click="cancelAppointment({{ $appt->id }})" class="px-3 py-1.5 rounded-lg bg-red-600 text-white text-xs font-semibold hover:bg-red-700 cursor-pointer">
                                            Cancel
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-sm text-[#263632]/70">
                                No appointments found.
                                <a href="{{ route('doctors.index') }}" class="font-semibold text-[#16766D] underline ml-1">Find a Doctor</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($activeTab === 'history' && $patientVisitTimeline->isNotEmpty())
            <div class="bg-white rounded-3xl p-6 border border-[#123F3B]/10 shadow-sm space-y-3">
                <h2 class="text-base font-bold text-[#123F3B]">Chronological Visit & Care Timeline</h2>
                <div class="space-y-2">
                    @foreach($patientVisitTimeline as $ev)
                        <div class="p-3.5 rounded-2xl bg-[#F7F5EF]/60 border border-[#123F3B]/10 text-xs flex items-start justify-between gap-3">
                            <div>
                                <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#123F3B] text-white mr-1.5">{{ $ev['type'] }}</span>
                                <strong class="text-[#123F3B]">{{ $ev['title'] }}</strong>
                                @if($ev['detail'])
                                    <p class="text-[#263632]/75 mt-1">{{ $ev['detail'] }}</p>
                                @endif
                            </div>
                            <span class="text-[11px] font-mono text-[#263632]/70 whitespace-nowrap">{{ $ev['date'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @elseif($activeTab === 'clinical')
        <div class="space-y-6">
            @if($upcomingFollowUps->isNotEmpty())
                <div class="bg-[#16766D]/10 border border-[#16766D]/25 rounded-2xl p-5 space-y-2">
                    <h2 class="text-sm font-bold text-[#123F3B]">Upcoming Follow-Ups</h2>
                    @foreach($upcomingFollowUps as $fu)
                        <div class="text-xs text-[#263632]">
                            <strong>{{ $fu->follow_up_date->format('M d, Y') }}</strong> &mdash; {{ $fu->doctor?->full_name }}
                            @if($fu->follow_up_instructions) ({{ $fu->follow_up_instructions }}) @endif
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-3xl p-6 border border-[#123F3B]/10 shadow-sm space-y-4">
                    <h2 class="text-lg font-bold text-[#123F3B]">Shared Consultations ({{ $sharedConsultations->count() }})</h2>
                    @forelse($sharedConsultations as $c)
                        <div class="p-4 rounded-2xl bg-[#F7F5EF]/60 border border-[#123F3B]/10 text-xs space-y-1.5">
                            <div class="flex justify-between font-semibold text-[#123F3B]">
                                <span>{{ $c->doctor?->full_name }}</span>
                                <span>{{ $c->consultation_date->format('M d, Y') }}</span>
                            </div>
                            <p><strong>Complaints:</strong> {{ $c->presenting_complaints }}</p>
                            @if($c->assessment)<p><strong>Assessment:</strong> {{ $c->assessment }}</p>@endif
                            @if($c->consultation_notes)<p><strong>Notes:</strong> {{ $c->consultation_notes }}</p>@endif
                        </div>
                    @empty
                        <p class="text-xs text-[#263632]/70">No shared consultation records yet.</p>
                    @endforelse
                </div>

                <div class="bg-white rounded-3xl p-6 border border-[#123F3B]/10 shadow-sm space-y-4">
                    <h2 class="text-lg font-bold text-[#123F3B]">My Prescriptions ({{ $myPrescriptions->count() }})</h2>
                    @forelse($myPrescriptions as $rx)
                        <div class="p-4 rounded-2xl bg-[#F7F5EF]/60 border border-[#123F3B]/10 text-xs flex items-center justify-between gap-3">
                            <div>
                                <div class="font-bold text-[#123F3B]">Rx #{{ $rx->id }} &bull; {{ $rx->doctor?->full_name }}</div>
                                <div class="text-[#263632]/75 mt-0.5">
                                    {{ $rx->prescription_date->format('M d, Y') }} &bull;
                                    {{ collect($rx->items ?? [])->pluck('medicine')->filter()->implode(', ') ?: 'Prescription' }}
                                    ({{ count($rx->items ?? []) }} {{ Str::plural('medicine', count($rx->items ?? [])) }})
                                </div>
                            </div>
                            <a href="{{ route('prescriptions.print', $rx) }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-[#123F3B] text-white font-semibold hover:bg-[#16766D]">
                                View / Print
                            </a>
                        </div>
                    @empty
                        <p class="text-xs text-[#263632]/70">No prescriptions issued yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @elseif($activeTab === 'profile')
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#123F3B]/10 shadow-sm max-w-2xl">
            <h2 class="text-lg font-bold text-[#123F3B] mb-4">My Profile</h2>
            <form wire:submit="updateProfile" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-[#123F3B] mb-1">Full Name *</label>
                    <input type="text" wire:model="name" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                    @error('name') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#123F3B] mb-1">Email Address *</label>
                    <input type="email" wire:model="email" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                    @error('email') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#123F3B] mb-1">Phone Number *</label>
                    <input type="text" wire:model="phone" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                    @error('phone') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="px-6 py-3 rounded-xl bg-[#123F3B] text-white text-sm font-semibold hover:bg-[#16766D] transition-colors cursor-pointer">
                    Save Profile
                </button>
            </form>
        </div>
    @elseif($activeTab === 'payments')
        <div class="bg-white rounded-3xl border border-[#123F3B]/10 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-[#123F3B]/10">
                <h2 class="text-lg font-bold text-[#123F3B]">My Clinic Payments & Receipts</h2>
                <p class="text-xs text-[#263632]/70">View your consultation fee receipts and outstanding balances.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#123F3B]/10 bg-[#F7F5EF]/70 text-[11px] font-semibold uppercase tracking-wider text-[#123F3B]/75">
                            <th class="py-3 px-4">Receipt & Date</th>
                            <th class="py-3 px-4">Doctor & Clinic</th>
                            <th class="py-3 px-4">Fee / Paid / Balance</th>
                            <th class="py-3 px-4">Method</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Receipt</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#123F3B]/10 text-xs">
                        @forelse($myPayments as $pay)
                            <tr>
                                <td class="py-3 px-4">
                                    <div class="font-mono font-semibold text-[#123F3B]">{{ $pay->receipt_number }}</div>
                                    <div class="text-[#263632]/70">{{ $pay->payment_date->format('M d, Y') }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-[#123F3B]">{{ $pay->doctor?->full_name ?? 'Doctor' }}</div>
                                    <div class="text-[#263632]/70">{{ $pay->doctor?->clinic_name }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div>Total: <strong>PKR {{ number_format($pay->total_fee, 2) }}</strong></div>
                                    <div class="text-[#16766D]">Paid: PKR {{ number_format($pay->amount_paid, 2) }}</div>
                                    @if((float) $pay->remaining_balance > 0)
                                        <div class="text-amber-700 font-semibold">Balance: PKR {{ number_format($pay->remaining_balance, 2) }}</div>
                                    @endif
                                </td>
                                <td class="py-3 px-4">{{ $pay->payment_method }}</td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-full font-semibold {{ $pay->status === 'paid' ? 'bg-[#16766D]/15 text-[#16766D]' : ($pay->status === 'refunded' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800') }}">
                                        {{ str_replace('_', ' ', ucfirst($pay->status)) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <a href="{{ route('clinic.receipts.print', $pay) }}" target="_blank" class="inline-block px-3 py-1.5 rounded-lg bg-[#123F3B] text-white font-semibold hover:bg-[#16766D]">
                                        Print Receipt
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-[#263632]/65">No clinic payment receipts recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @elseif($activeTab === 'complaints')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <form wire:submit="submitComplaint" class="lg:col-span-5 bg-white rounded-3xl p-6 border border-[#123F3B]/10 shadow-sm space-y-4">
                <h2 class="text-lg font-bold text-[#123F3B]">Submit a Complaint or Issue</h2>
                <p class="text-xs text-[#263632]/70">Report scheduling, billing, or clinic conduct concerns for administrative review.</p>
                <div>
                    <label class="block text-xs font-semibold text-[#123F3B] mb-1">Related Appointment (Optional)</label>
                    <select wire:model="complaintAppointmentId" class="w-full rounded-xl border border-[#123F3B]/20 bg-white px-3 py-2 text-xs">
                        <option value="">— General Platform Issue —</option>
                        @foreach($allPatientAppointments as $ap)
                            <option value="{{ $ap->id }}">{{ $ap->doctor?->full_name }} &bull; {{ $ap->preferred_date->format('M d, Y') }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#123F3B] mb-1">Category *</label>
                    <select wire:model="complaintCategory" class="w-full rounded-xl border border-[#123F3B]/20 bg-white px-3 py-2 text-xs">
                        @foreach(\App\Models\PatientComplaint::CATEGORIES as $cKey => $cLabel)
                            <option value="{{ $cKey }}">{{ $cLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#123F3B] mb-1">Subject *</label>
                    <input type="text" wire:model="complaintSubject" placeholder="Brief summary" class="w-full rounded-xl border border-[#123F3B]/20 px-3 py-2 text-xs">
                    @error('complaintSubject') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#123F3B] mb-1">Details *</label>
                    <textarea rows="4" wire:model="complaintDescription" placeholder="Describe your concern..." class="w-full rounded-xl border border-[#123F3B]/20 px-3 py-2 text-xs"></textarea>
                    @error('complaintDescription') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#123F3B] text-white text-xs font-semibold hover:bg-[#16766D] cursor-pointer">
                    Submit Complaint
                </button>
            </form>

            <div class="lg:col-span-7 bg-white rounded-3xl border border-[#123F3B]/10 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-[#123F3B]/10">
                    <h3 class="text-base font-bold text-[#123F3B]">My Submitted Complaints</h3>
                </div>
                <div class="divide-y divide-[#123F3B]/10 text-xs">
                    @forelse($myComplaints as $mc)
                        <div class="p-4 space-y-1.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-[#123F3B]">{{ $mc->subject }}</span>
                                <span class="px-2.5 py-0.5 rounded-full font-semibold {{ $mc->status === 'resolved' ? 'bg-[#16766D]/15 text-[#16766D]' : 'bg-amber-100 text-amber-800' }}">
                                    {{ str_replace('_', ' ', ucfirst($mc->status)) }}
                                </span>
                            </div>
                            <p class="text-[#263632]/80">{{ $mc->description }}</p>
                            @if($mc->admin_response)
                                <div class="p-2.5 rounded-xl bg-[#F7F5EF] text-[#123F3B]">
                                    <strong>Admin Response:</strong> {{ $mc->admin_response }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="p-8 text-center text-[#263632]/65">No complaints submitted.</div>
                    @endforelse
                </div>
            </div>
        </div>
    @elseif($activeTab === 'notifications')
        <div class="bg-white rounded-3xl border border-[#123F3B]/10 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-[#123F3B]/10">
                <h2 class="text-lg font-bold text-[#123F3B]">Notifications & Reminders</h2>
                <p class="text-xs text-[#263632]/70">Live updates for your appointments, follow-ups, and support requests.</p>
            </div>
            <div class="divide-y divide-[#123F3B]/10 text-xs">
                @forelse($patientNotifications as $notif)
                    <div class="p-4 flex items-start justify-between gap-3">
                        <div>
                            <span class="inline-block px-2 py-0.5 rounded-full bg-[#16766D]/15 text-[#16766D] font-semibold mr-1.5">{{ $notif['badge'] }}</span>
                            <span class="text-[#123F3B]">{{ $notif['message'] }}</span>
                        </div>
                        <span class="font-mono text-[11px] text-[#263632]/65 whitespace-nowrap">{{ $notif['date'] }}</span>
                    </div>
                @empty
                    <div class="p-8 text-center text-[#263632]/65">No notifications yet.</div>
                @endforelse
            </div>
        </div>
    @else
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#123F3B]/10 shadow-sm max-w-2xl">
            <h2 class="text-lg font-bold text-[#123F3B] mb-4">Account Settings &mdash; Change Password</h2>
            <form wire:submit="updatePassword" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-[#123F3B] mb-1">Current Password *</label>
                    <input type="password" wire:model="current_password" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                    @error('current_password') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#123F3B] mb-1">New Password (min 8 characters) *</label>
                    <input type="password" wire:model="new_password" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                    @error('new_password') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#123F3B] mb-1">Confirm New Password *</label>
                    <input type="password" wire:model="new_password_confirmation" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                </div>
                <button type="submit" class="px-6 py-3 rounded-xl bg-[#123F3B] text-white text-sm font-semibold hover:bg-[#16766D] transition-colors cursor-pointer">
                    Update Password
                </button>
            </form>
        </div>
    @endif

    {{-- Appointment Details Modal --}}
    @if($selectedAppointment)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-[#123F3B]/15 relative">
                <button type="button" wire:click="closeModal" class="absolute top-4 right-4 p-2 rounded-lg text-[#263632]/60 hover:bg-[#F7F5EF] cursor-pointer" aria-label="Close">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                <h2 class="text-xl font-bold text-[#123F3B]">Appointment Details</h2>
                <p class="text-xs text-[#16766D] font-medium mt-0.5">{{ $selectedAppointment->doctor?->full_name }}</p>

                <dl class="mt-5 space-y-3 text-sm bg-[#F7F5EF]/70 p-4 rounded-2xl border border-[#123F3B]/10">
                    <div>
                        <dt class="text-xs text-[#263632]/65">Clinic & Address</dt>
                        <dd class="font-medium text-[#123F3B]">
                            @if($selectedAppointment->branch)
                                {{ $selectedAppointment->branch->name }} &mdash; {{ $selectedAppointment->branch->address }}, {{ $selectedAppointment->branch->city }}
                            @else
                                {{ $selectedAppointment->doctor?->clinic_name }} &mdash; {{ $selectedAppointment->doctor?->clinic_address }}, {{ $selectedAppointment->doctor?->city }}
                            @endif
                        </dd>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <dt class="text-xs text-[#263632]/65">Date</dt>
                            <dd class="font-medium text-[#123F3B]">{{ $selectedAppointment->preferred_date->format('M d, Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-[#263632]/65">Time Slot</dt>
                            <dd class="font-medium text-[#123F3B]">{{ $selectedAppointment->preferred_time ?: '—' }}</dd>
                        </div>
                    </div>
                    <div>
                        <dt class="text-xs text-[#263632]/65">Status</dt>
                        <dd class="font-semibold text-[#123F3B]">{{ $selectedAppointment->status === 'requested' ? 'Pending Doctor Confirmation' : ucfirst($selectedAppointment->status) }}</dd>
                    </div>
                    @if($selectedAppointment->notes)
                        <div>
                            <dt class="text-xs text-[#263632]/65">Your Notes</dt>
                            <dd class="text-[#263632]">{{ $selectedAppointment->notes }}</dd>
                        </div>
                    @endif
                </dl>

                <div class="mt-6 flex justify-end gap-2">
                    @if($this->canCancel($selectedAppointment))
                        <button type="button" wire:click="cancelAppointment({{ $selectedAppointment->id }})" class="px-4 py-2 rounded-xl bg-red-600 text-white text-xs font-semibold hover:bg-red-700 cursor-pointer">
                            Cancel Appointment
                        </button>
                    @endif
                    <button type="button" wire:click="closeModal" class="px-4 py-2 rounded-xl border border-[#123F3B]/20 text-xs font-semibold text-[#123F3B] cursor-pointer">
                        Close
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Submit Review Modal --}}
    @if($reviewingAppointmentId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-[#123F3B]/15 relative">
                <button type="button" wire:click="closeModal" class="absolute top-4 right-4 p-2 rounded-lg text-[#263632]/60 hover:bg-[#F7F5EF] cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                <h2 class="text-xl font-bold text-[#123F3B]">Rate Your Consultation</h2>
                <p class="text-xs text-[#263632]/70 mt-1">Share genuine feedback from your completed visit. Reviews are moderated before appearing publicly.</p>

                <form wire:submit="submitReview" class="mt-5 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1.5">Star Rating *</label>
                        <select wire:model="reviewRating" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                            <option value="5">5 Stars — Excellent</option>
                            <option value="4">4 Stars — Very Good</option>
                            <option value="3">3 Stars — Good</option>
                            <option value="2">2 Stars — Fair</option>
                            <option value="1">1 Star — Poor</option>
                        </select>
                        @error('reviewRating') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1">Short Title (Optional)</label>
                        <input type="text" wire:model="reviewTitle" placeholder="e.g. Thorough consultation and clear guidance" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                        @error('reviewTitle') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1">Your Feedback (min 10 characters) *</label>
                        <textarea wire:model="reviewComment" rows="3" placeholder="Describe your experience with the doctor and clinic..." class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]"></textarea>
                        @error('reviewComment') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="closeModal" class="px-4 py-2.5 rounded-xl border border-[#123F3B]/20 text-xs font-semibold text-[#123F3B] cursor-pointer">Cancel</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#123F3B] text-white text-xs font-semibold hover:bg-[#16766D] cursor-pointer">Submit Review</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
