<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    @php
        $docTabLabels = [
            'daily' => 'Daily Practice',
            'appointments' => 'Schedule & Appointments',
            'patients' => 'Patients',
            'availability' => 'Availability & Holidays',
            'profile' => 'Practice Profile',
            'verification' => 'NCH Verification',
            'reviews' => 'Reviews',
            'subscription' => 'Subscription',
            'finance' => 'Clinic Finance',
            'branches' => 'Branches',
            'staff' => 'Staff',
            'settings' => 'Clinic Settings',
        ];
        $docCrumbs = [
            ['label' => 'Dashboard', 'wireClick' => "\$set('activeTab', 'daily')"],
            ['label' => $docTabLabels[$activeTab] ?? ucfirst($activeTab), 'wireClick' => "\$set('activeTab', '{$activeTab}')"],
        ];
        if ($activeTab === 'patients' && $selectedPatientAppointment) {
            $docCrumbs[] = ['label' => 'Patient Details'];
        }
    @endphp
    <x-portal-nav
        :breadcrumbs="$docCrumbs"
        :showBack="$activeTab !== 'daily' || $selectedPatientAppointment !== null"
        :backWireClick="($activeTab === 'patients' && $selectedPatientAppointment) ? '\$set(\'selectedPatientAppointmentId\', null)' : '\$set(\'activeTab\', \'daily\')'"
        dashboardWireClick="$set('activeTab', 'daily')"
    />

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-semibold uppercase tracking-widest text-[#16766D]">Practitioner Portal</span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#123F3B]">{{ $doctor->full_name }}</h1>
            <p class="text-xs text-[#263632]/70 mt-1">{{ $doctor->qualification }} &bull; {{ $doctor->clinic_name }}, {{ $doctor->city }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            @if($doctor->application_status === 'approved')
                <a href="{{ route('doctors.show', $doctor->slug) }}" class="px-4 py-2 rounded-xl border border-[#123F3B]/20 text-xs font-semibold text-[#123F3B] hover:bg-white">
                    View Public Profile
                </a>
            @endif
            <button type="button" wire:click="logout" class="px-4 py-2 rounded-xl bg-[#123F3B] text-white text-xs font-semibold hover:bg-[#16766D] cursor-pointer">
                Sign Out
            </button>
        </div>
    </div>

    {{-- Status Summary --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-[#123F3B]/10 shadow-sm">
            <span class="text-xs text-[#263632]/65 block">Directory Listing Status</span>
            <div class="mt-2">
                @if($doctor->application_status === 'approved')
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#16766D]/15 text-[#16766D]">Approved & Live</span>
                @elseif($doctor->application_status === 'pending')
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Pending Admin Review</span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Rejected</span>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-[#123F3B]/10 shadow-sm">
            <span class="text-xs text-[#263632]/65 block">NCH Verification Status (Admin Managed)</span>
            <div class="mt-2">
                @if($doctor->isNchVerified())
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#16766D]/15 text-[#16766D]">NCH Verified</span>
                @elseif($doctor->nch_verification_status === 'pending_review')
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Pending NCH Review</span>
                @elseif($doctor->nch_verification_status === 'more_info_required')
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">More Info Required</span>
                @elseif($doctor->nch_verification_status === 'rejected')
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Verification Rejected</span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-stone-100 text-stone-700">Not Independently Verified</span>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-[#123F3B]/10 shadow-sm">
            <span class="text-xs text-[#263632]/65 block">Appointment Requests</span>
            <p class="text-2xl font-bold text-[#123F3B] mt-1">{{ $appointments->count() }}</p>
        </div>
    </div>

    {{-- Financial Summary Strip --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
        <div class="bg-white rounded-2xl p-4 border border-[#123F3B]/10 shadow-sm">
            <span class="text-[11px] font-medium text-[#263632]/65 block">Today's Collections</span>
            <p class="text-lg font-bold text-[#16766D] mt-1">PKR {{ number_format($financeSummary['today_collections'], 0) }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-[#123F3B]/10 shadow-sm">
            <span class="text-[11px] font-medium text-[#263632]/65 block">This Month's Collections</span>
            <p class="text-lg font-bold text-[#123F3B] mt-1">PKR {{ number_format($financeSummary['month_collections'], 0) }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-[#123F3B]/10 shadow-sm">
            <span class="text-[11px] font-medium text-[#263632]/65 block">Pending Patient Payments</span>
            <p class="text-lg font-bold text-amber-700 mt-1">PKR {{ number_format($financeSummary['pending_balances'], 0) }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-[#123F3B]/10 shadow-sm">
            <span class="text-[11px] font-medium text-[#263632]/65 block">Monthly Clinic Expenses</span>
            <p class="text-lg font-bold text-red-700 mt-1">PKR {{ number_format($financeSummary['month_expenses'], 0) }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-[#123F3B]/10 shadow-sm col-span-2 md:col-span-1">
            <span class="text-[11px] font-medium text-[#263632]/65 block">Net Clinic Income (Month)</span>
            <p class="text-lg font-bold {{ $financeSummary['net_month_income'] >= 0 ? 'text-[#16766D]' : 'text-red-700' }} mt-1">PKR {{ number_format($financeSummary['net_month_income'], 0) }}</p>
        </div>
    </div>

    @if($doctor->application_status !== 'approved')
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 text-xs text-amber-900 space-y-1">
            <div class="font-bold text-sm">Application Status: {{ ucfirst($doctor->application_status) }}</div>
            <p>Appointment management and public booking availability are locked until an administrator approves your directory application. You may still update your practice profile and upload NCH verification documents.</p>
        </div>
    @elseif(!$doctor->onboarding_dismissed && $onboardingProgress < 100)
        <div class="bg-white rounded-3xl p-6 border border-[#16766D]/25 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <span class="text-[11px] font-semibold uppercase tracking-widest text-[#16766D]">Welcome to HOMEOCARE Pakistan</span>
                    <h2 class="text-lg font-bold text-[#123F3B]">Complete Your Practice Onboarding ({{ $onboardingProgress }}%)</h2>
                </div>
                <button type="button" wire:click="dismissOnboarding" class="text-xs font-semibold text-[#263632]/70 hover:text-[#123F3B] underline cursor-pointer self-start sm:self-auto">
                    Skip for now
                </button>
            </div>

            <div class="w-full h-2.5 rounded-full bg-[#F7F5EF] overflow-hidden">
                <div class="h-full bg-[#16766D] rounded-full transition-all" style="width: {{ $onboardingProgress }}%"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach($onboardingSteps as $step)
                    <button type="button" wire:click="$set('activeTab', '{{ $step['tab'] }}')" class="text-left p-3.5 rounded-2xl border transition-colors cursor-pointer {{ $step['done'] ? 'bg-[#16766D]/10 border-[#16766D]/30' : 'bg-[#F7F5EF]/60 border-[#123F3B]/15 hover:border-[#16766D]' }}">
                        <div class="text-[11px] font-semibold {{ $step['done'] ? 'text-[#16766D]' : 'text-amber-700' }}">
                            {{ $step['done'] ? '✓ Completed' : 'Pending' }}
                        </div>
                        <div class="text-xs font-bold text-[#123F3B] mt-1">{{ $step['label'] }}</div>
                    </button>
                @endforeach
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-[#123F3B]/10">
                @foreach($optionalSetupSteps as $ostep)
                    <button type="button" wire:click="$set('activeTab', '{{ $ostep['tab'] }}')" class="text-left p-3 rounded-2xl border transition-colors cursor-pointer {{ $ostep['done'] ? 'bg-[#16766D]/5 border-[#16766D]/25' : 'bg-[#F7F5EF]/40 border-[#123F3B]/10 hover:border-[#16766D]' }}">
                        <div class="text-[10px] font-semibold uppercase tracking-wider {{ $ostep['done'] ? 'text-[#16766D]' : 'text-[#263632]/65' }}">
                            {{ $ostep['done'] ? '✓ Ready' : 'Recommended' }}
                        </div>
                        <div class="text-xs font-semibold text-[#123F3B] mt-0.5">{{ $ostep['label'] }}</div>
                    </button>
                @endforeach
            </div>
        </div>
    @elseif($doctor->onboarding_dismissed && $onboardingProgress < 100)
        <div class="flex justify-end">
            <button type="button" wire:click="reopenOnboarding" class="text-xs font-semibold text-[#16766D] underline cursor-pointer">
                Resume Onboarding Checklist ({{ $onboardingProgress }}% complete)
            </button>
        </div>
    @endif

    @if($doctor->admin_notes)
        <div class="bg-[#C5A66A]/15 border border-[#C5A66A]/40 rounded-2xl px-5 py-3.5 text-xs text-[#123F3B]">
            <strong>Administrator Note:</strong> {{ $doctor->admin_notes }}
        </div>
    @endif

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

    {{-- Tabs --}}
    <div class="flex flex-wrap gap-2 border-b border-[#123F3B]/10 pb-3">
        <button type="button" wire:click="$set('activeTab', 'daily')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'daily' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
            Daily Practice
        </button>
        <button type="button" wire:click="$set('activeTab', 'appointments')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'appointments' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
            Schedule & Appointments ({{ $appointments->count() }})
        </button>
        @if($isOwnerDoctor)
            <button type="button" wire:click="$set('activeTab', 'patients')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'patients' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
                Patients & Cases ({{ $doctorPatients->count() }})
            </button>
            <button type="button" wire:click="$set('activeTab', 'availability')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'availability' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
                Availability & Holidays
            </button>
            <button type="button" wire:click="$set('activeTab', 'profile')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'profile' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
                Edit Practice Profile
            </button>
            <button type="button" wire:click="$set('activeTab', 'verification')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'verification' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
                NCH Verification
            </button>
            <button type="button" wire:click="$set('activeTab', 'reviews')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'reviews' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
                Reviews ({{ $totalReviews }})
            </button>
            <button type="button" wire:click="$set('activeTab', 'subscription')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'subscription' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
                Subscription
            </button>
        @endif
        @if($isOwnerDoctor || $this->canDo('record_payment'))
            <button type="button" wire:click="$set('activeTab', 'finance')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'finance' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
                Clinic Finance
            </button>
        @endif
        @if($isOwnerDoctor || $this->canDo('manage_branch'))
            <button type="button" wire:click="$set('activeTab', 'branches')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'branches' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
                Branches ({{ $branches->count() }})
            </button>
            <button type="button" wire:click="$set('activeTab', 'settings')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'settings' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
                Clinic Settings
            </button>
        @endif
        @if($isOwnerDoctor || $this->canDo('manage_staff'))
            <button type="button" wire:click="$set('activeTab', 'staff')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'staff' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
                Staff ({{ $staffMembers->count() }})
            </button>
        @endif
    </div>

    @if($activeTab === 'appointments')
        <div class="bg-white rounded-2xl p-4 border border-[#123F3B]/10 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex flex-wrap gap-2">
                @foreach([
                    'all' => 'All',
                    'today' => "Today ({$todayCount})",
                    'daily' => 'Daily View',
                    'weekly' => 'Weekly View',
                    'upcoming' => 'Upcoming',
                ] as $key => $label)
                    <button type="button" wire:click="$set('scheduleView', '{{ $key }}')" class="px-3.5 py-2 rounded-xl text-xs font-semibold cursor-pointer {{ $scheduleView === $key ? 'bg-[#16766D] text-white' : 'bg-[#F7F5EF] text-[#123F3B] hover:bg-[#123F3B]/10' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            @if(in_array($scheduleView, ['daily', 'weekly'], true))
                <div class="flex items-center gap-2">
                    <label class="text-xs font-semibold text-[#123F3B]">Reference Date:</label>
                    <input type="date" wire:model.live="scheduleDate" class="rounded-xl border border-[#123F3B]/20 px-3 py-1.5 text-xs focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                </div>
            @endif
        </div>
        <div class="bg-white rounded-2xl border border-[#123F3B]/10 shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#123F3B]/10 bg-[#F7F5EF]/70 text-[11px] font-semibold uppercase tracking-wider text-[#123F3B]/75">
                        <th class="py-3.5 px-4">Patient</th>
                        <th class="py-3.5 px-4">Preferred Date & Time</th>
                        <th class="py-3.5 px-4">Notes</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#123F3B]/10 text-sm">
                    @forelse($appointments as $appt)
                        <tr class="hover:bg-[#F7F5EF]/40">
                            <td class="py-4 px-4">
                                <div class="font-semibold text-[#123F3B]">{{ $appt->patient_name }}</div>
                                <div class="text-xs text-[#263632]/70">{{ $appt->patient_phone }} @if($appt->patient_email) &bull; {{ $appt->patient_email }} @endif</div>
                            </td>
                            <td class="py-4 px-4 text-xs">{{ $appt->preferred_date->format('M d, Y') }} &bull; {{ $appt->preferred_time }}</td>
                            <td class="py-4 px-4 text-xs text-[#263632]/75 max-w-xs">{{ $appt->notes ?: '—' }}</td>
                            <td class="py-4 px-4">
                                @if($appt->status === 'confirmed')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#16766D]/15 text-[#16766D]">Confirmed</span>
                                @elseif($appt->status === 'completed')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#123F3B]/15 text-[#123F3B]">Completed</span>
                                @elseif($appt->status === 'cancelled')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Cancelled</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Requested</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right">
                                <div class="inline-flex flex-wrap justify-end gap-1.5">
                                    @if($appt->status === 'requested')
                                        <button type="button" wire:click="updateAppointmentStatus({{ $appt->id }}, 'confirmed')" class="px-3 py-1.5 rounded-lg bg-[#16766D] text-white text-xs font-semibold hover:bg-[#123F3B] cursor-pointer">
                                            Confirm
                                        </button>
                                    @endif
                                    @if($appt->status === 'confirmed')
                                        <button type="button" wire:click="updateAppointmentStatus({{ $appt->id }}, 'completed')" class="px-3 py-1.5 rounded-lg bg-[#123F3B] text-white text-xs font-semibold hover:bg-[#16766D] cursor-pointer">
                                            Mark Completed
                                        </button>
                                    @endif
                                    @if(in_array($appt->status, ['requested', 'confirmed'], true))
                                        <button type="button" wire:click="updateAppointmentStatus({{ $appt->id }}, 'cancelled')" class="px-3 py-1.5 rounded-lg bg-red-600 text-white text-xs font-semibold hover:bg-red-700 cursor-pointer">
                                            Cancel
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-sm text-[#263632]/70">No appointment requests received yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @elseif($activeTab === 'patients')
        <div class="space-y-6">
            @if(!$canClinicalRecords)
                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900">
                    <strong>Active Subscription Required:</strong> Creating new consultations, prescriptions, or follow-ups requires an active subscription. Historical records remain accessible.
                </div>
            @endif

            {{-- Follow-Up Overview --}}
            @if($upcomingFollowUps->isNotEmpty() || $overdueFollowUps->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-white rounded-2xl p-4 border border-[#16766D]/25 shadow-sm">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#16766D] mb-2">Upcoming Follow-Ups ({{ $upcomingFollowUps->count() }})</h3>
                        <div class="space-y-1.5 text-xs">
                            @forelse($upcomingFollowUps->take(5) as $fu)
                                <div class="flex justify-between">
                                    <span class="font-semibold text-[#123F3B]">{{ $fu->patient_name }}</span>
                                    <span class="text-[#263632]/75">{{ $fu->follow_up_date->format('M d, Y') }}</span>
                                </div>
                            @empty
                                <p class="text-[#263632]/65">None scheduled.</p>
                            @endforelse
                        </div>
                    </div>
                    <div class="bg-white rounded-2xl p-4 border border-red-200 shadow-sm">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-red-700 mb-2">Overdue Follow-Ups ({{ $overdueFollowUps->count() }})</h3>
                        <div class="space-y-1.5 text-xs">
                            @forelse($overdueFollowUps->take(5) as $ofu)
                                <div class="flex justify-between">
                                    <span class="font-semibold text-[#123F3B]">{{ $ofu->patient_name }}</span>
                                    <span class="text-red-700">{{ $ofu->follow_up_date->format('M d, Y') }}</span>
                                </div>
                            @empty
                                <p class="text-[#263632]/65">No overdue follow-ups.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                {{-- Left: Doctor's Patient List --}}
                <div class="lg:col-span-4 bg-white rounded-3xl p-5 border border-[#123F3B]/10 shadow-sm space-y-4">
                    <div>
                        <h2 class="text-base font-bold text-[#123F3B]">My Patients</h2>
                        <input type="text" wire:model.live.debounce.300ms="patientSearch" placeholder="Search patient name or phone..." class="mt-2 w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/50 px-3.5 py-2 text-xs">
                    </div>
                    <div class="space-y-2 max-h-[500px] overflow-y-auto">
                        @forelse($doctorPatients as $pat)
                            <button type="button" wire:click="selectPatient({{ $pat->latest_appointment_id }})" class="w-full text-left p-3 rounded-2xl border transition-colors cursor-pointer {{ $selectedPatientAppointment && $selectedPatientAppointment->patient_name === $pat->patient_name && $selectedPatientAppointment->patient_phone === $pat->patient_phone ? 'bg-[#123F3B] text-white border-[#123F3B]' : 'bg-[#F7F5EF]/60 text-[#123F3B] border-[#123F3B]/10 hover:border-[#16766D]' }}">
                                <div class="font-bold text-sm">{{ $pat->patient_name }}</div>
                                <div class="text-[11px] opacity-80">{{ $pat->patient_phone }} &bull; {{ $pat->visits_count }} {{ Str::plural('visit', $pat->visits_count) }}</div>
                            </button>
                        @empty
                            <p class="text-xs text-[#263632]/65">No patients yet. Patients appear here once they book an appointment with you.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Right: Selected Patient Case, Consultations & Prescriptions --}}
                <div class="lg:col-span-8 space-y-6">
                    @if(!$selectedPatientAppointment)
                        <div class="bg-white rounded-3xl p-10 border border-[#123F3B]/10 text-center text-sm text-[#263632]/70">
                            Select a patient from the list to view appointment history, record a consultation, issue a prescription, or schedule a follow-up.
                        </div>
                    @else
                        <div class="bg-white rounded-3xl p-6 border border-[#123F3B]/10 shadow-sm space-y-5">
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#123F3B]/10 pb-4">
                                <div>
                                    <h2 class="text-lg font-bold text-[#123F3B]">{{ $selectedPatientAppointment->patient_name }}</h2>
                                    <p class="text-xs text-[#263632]/75">{{ $selectedPatientAppointment->patient_phone }} @if($selectedPatientAppointment->patient_email) &bull; {{ $selectedPatientAppointment->patient_email }} @endif</p>
                                </div>
                                <span class="text-xs font-semibold text-[#16766D]">{{ $selectedPatientAppointments->count() }} Appointments</span>
                            </div>

                            {{-- Consultation Form --}}
                            <form wire:submit="saveConsultation" class="space-y-3 bg-[#F7F5EF]/50 p-4 rounded-2xl border border-[#123F3B]/10">
                                <h3 class="text-sm font-bold text-[#123F3B]">{{ $editingConsultationId ? 'Edit Consultation Record' : 'New Consultation & Case Record' }}</h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#123F3B] mb-1">Consultation Date *</label>
                                        <input type="date" wire:model="consultDate" class="w-full rounded-xl border border-[#123F3B]/20 bg-white px-3 py-2 text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#123F3B] mb-1">Follow-Up Date (Optional)</label>
                                        <input type="date" wire:model="followUpDate" min="{{ now()->toDateString() }}" class="w-full rounded-xl border border-[#123F3B]/20 bg-white px-3 py-2 text-xs">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-[#123F3B] mb-1">Presenting Complaints *</label>
                                    <textarea wire:model="presentingComplaints" rows="2" class="w-full rounded-xl border border-[#123F3B]/20 bg-white px-3 py-2 text-xs"></textarea>
                                    @error('presentingComplaints') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#123F3B] mb-1">Case History</label>
                                        <textarea wire:model="caseHistory" rows="2" class="w-full rounded-xl border border-[#123F3B]/20 bg-white px-3 py-2 text-xs"></textarea>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#123F3B] mb-1">Observations & Assessment</label>
                                        <textarea wire:model="observations" rows="2" class="w-full rounded-xl border border-[#123F3B]/20 bg-white px-3 py-2 text-xs"></textarea>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-[#123F3B] mb-1">Consultation Notes</label>
                                        <textarea wire:model="consultationNotes" rows="2" class="w-full rounded-xl border border-[#123F3B]/20 bg-white px-3 py-2 text-xs"></textarea>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-[#123F3B] mb-1">Follow-Up Instructions</label>
                                        <textarea wire:model="followUpInstructions" rows="2" class="w-full rounded-xl border border-[#123F3B]/20 bg-white px-3 py-2 text-xs"></textarea>
                                    </div>
                                </div>
                                <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                                    <label class="inline-flex items-center gap-2 text-xs text-[#123F3B]">
                                        <input type="checkbox" wire:model="shareWithPatient" class="rounded text-[#16766D]">
                                        Share consultation summary with patient
                                    </label>
                                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#123F3B] text-white text-xs font-semibold hover:bg-[#16766D] cursor-pointer">
                                        {{ $editingConsultationId ? 'Update Consultation' : 'Save Consultation' }}
                                    </button>
                                </div>
                            </form>

                            {{-- Doctor-Controlled Multi-Medicine Prescription Form --}}
                            <form wire:submit="savePrescription" class="space-y-3 bg-[#F7F5EF]/50 p-4 rounded-2xl border border-[#123F3B]/10">
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-sm font-bold text-[#123F3B]">
                                        {{ $editingPrescriptionId ? "Edit Prescription #{$editingPrescriptionId}" : 'Issue Prescription (Multi-Medicine, Doctor-Entered)' }}
                                    </h3>
                                    <button type="button" wire:click="addRxRow" class="px-3 py-1 rounded-lg bg-[#123F3B] text-white text-[11px] font-semibold cursor-pointer">
                                        + Add Medicine
                                    </button>
                                </div>

                                <div class="space-y-3">
                                    @foreach($rxItems as $idx => $item)
                                        <div class="p-3 rounded-xl bg-white border border-[#123F3B]/10 space-y-2">
                                            <div class="flex items-center justify-between">
                                                <span class="text-[11px] font-bold text-[#16766D]">Medicine #{{ $idx + 1 }}</span>
                                                @if(count($rxItems) > 1)
                                                    <button type="button" wire:click="removeRxRow({{ $idx }})" class="text-[11px] font-semibold text-red-600 underline cursor-pointer">Remove</button>
                                                @endif
                                            </div>
                                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                                <div>
                                                    <input type="text" wire:model="rxItems.{{ $idx }}.medicine" placeholder="Medicine / Remedy *" class="w-full rounded-xl border border-[#123F3B]/20 bg-white px-3 py-2 text-xs">
                                                    @error("rxItems.{$idx}.medicine") <span class="text-[11px] text-red-600">{{ $message }}</span> @enderror
                                                </div>
                                                <div>
                                                    <input type="text" wire:model="rxItems.{{ $idx }}.potency" placeholder="Potency / Strength (e.g. 30C)" class="w-full rounded-xl border border-[#123F3B]/20 bg-white px-3 py-2 text-xs">
                                                </div>
                                                <div>
                                                    <input type="text" wire:model="rxItems.{{ $idx }}.dosage" placeholder="Dosage * (e.g. 5 drops)" class="w-full rounded-xl border border-[#123F3B]/20 bg-white px-3 py-2 text-xs">
                                                    @error("rxItems.{$idx}.dosage") <span class="text-[11px] text-red-600">{{ $message }}</span> @enderror
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                                <input type="text" wire:model="rxItems.{{ $idx }}.frequency" placeholder="Frequency (e.g. 3x daily)" class="w-full rounded-xl border border-[#123F3B]/20 bg-white px-3 py-2 text-xs">
                                                <input type="text" wire:model="rxItems.{{ $idx }}.duration" placeholder="Duration (e.g. 14 days)" class="w-full rounded-xl border border-[#123F3B]/20 bg-white px-3 py-2 text-xs">
                                                <input type="text" wire:model="rxItems.{{ $idx }}.instructions" placeholder="Instructions (optional)" class="w-full rounded-xl border border-[#123F3B]/20 bg-white px-3 py-2 text-xs">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div>
                                    <input type="text" wire:model="rxNotes" placeholder="Additional doctor notes (optional)" class="w-full rounded-xl border border-[#123F3B]/20 bg-white px-3 py-2 text-xs">
                                </div>
                                <div class="flex justify-end gap-2">
                                    @if($editingPrescriptionId)
                                        <button type="button" wire:click="cancelEditPrescription" class="px-4 py-2 rounded-xl border border-[#123F3B]/20 text-xs font-semibold text-[#123F3B] cursor-pointer">
                                            Cancel Edit
                                        </button>
                                    @endif
                                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#16766D] text-white text-xs font-semibold hover:bg-[#123F3B] cursor-pointer">
                                        {{ $editingPrescriptionId ? 'Update Prescription' : 'Save Prescription' }}
                                    </button>
                                </div>
                            </form>

                            {{-- Chronological Visit Timeline --}}
                            @if($patientVisitTimeline->isNotEmpty())
                                <div class="space-y-2">
                                    <h3 class="text-xs font-bold uppercase tracking-wider text-[#16766D]">Chronological Visit Timeline</h3>
                                    <div class="space-y-2 max-h-64 overflow-y-auto pr-1">
                                        @foreach($patientVisitTimeline as $ev)
                                            <div class="p-3 rounded-xl bg-[#F7F5EF]/60 border border-[#123F3B]/10 text-xs flex items-start justify-between gap-3">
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

                            {{-- Consultation History --}}
                            <div class="space-y-2">
                                <h3 class="text-xs font-bold uppercase tracking-wider text-[#16766D]">Consultation History ({{ $selectedPatientConsultations->count() }})</h3>
                                @forelse($selectedPatientConsultations as $c)
                                    <div class="p-3.5 rounded-xl border border-[#123F3B]/10 text-xs space-y-1.5">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <span class="font-bold text-[#123F3B]">{{ $c->consultation_date->format('M d, Y') }} &bull; {{ ucfirst(str_replace('_', ' ', $c->status)) }}</span>
                                            <div class="flex gap-2">
                                                <button type="button" wire:click="editConsultation({{ $c->id }})" class="text-[#16766D] font-semibold underline cursor-pointer">Edit</button>
                                                @if($c->follow_up_date && !$c->follow_up_appointment_id)
                                                    <button type="button" wire:click="scheduleFollowUpAppointment({{ $c->id }})" class="px-2.5 py-1 rounded-lg bg-[#C5A66A] text-[#123F3B] font-semibold cursor-pointer">
                                                        Book Follow-Up ({{ $c->follow_up_date->format('M d') }})
                                                    </button>
                                                @elseif($c->followUpAppointment)
                                                    <span class="text-[#16766D] font-semibold">Follow-Up Booked ({{ $c->followUpAppointment->preferred_date->format('M d') }})</span>
                                                @endif
                                            </div>
                                        </div>
                                        <p><strong>Complaints:</strong> {{ $c->presenting_complaints }}</p>
                                        @if($c->consultation_notes)<p><strong>Notes:</strong> {{ $c->consultation_notes }}</p>@endif
                                    </div>
                                @empty
                                    <p class="text-xs text-[#263632]/65">No consultations recorded yet.</p>
                                @endforelse
                            </div>

                            {{-- Prescriptions History --}}
                            <div class="space-y-2">
                                <h3 class="text-xs font-bold uppercase tracking-wider text-[#16766D]">Prescriptions ({{ $selectedPatientPrescriptions->count() }})</h3>
                                @forelse($selectedPatientPrescriptions as $rx)
                                    <div class="flex items-center justify-between p-3 rounded-xl border border-[#123F3B]/10 text-xs">
                                        <div>
                                            <span class="font-bold text-[#123F3B]">Rx #{{ $rx->id }}</span> &bull; {{ $rx->prescription_date->format('M d, Y') }}
                                            <span class="text-[#263632]/75 ml-1">({{ collect($rx->items ?? [])->pluck('medicine')->filter()->implode(', ') ?: 'Prescription' }})</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <button type="button" wire:click="editPrescription({{ $rx->id }})" class="px-3 py-1 rounded-lg bg-[#16766D]/10 text-[#16766D] font-semibold cursor-pointer">Edit</button>
                                            <a href="{{ route('prescriptions.print', $rx) }}" target="_blank" class="px-3 py-1 rounded-lg bg-[#F7F5EF] text-[#123F3B] font-semibold hover:bg-[#123F3B] hover:text-white">Print</a>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-xs text-[#263632]/65">No prescriptions issued yet.</p>
                                @endforelse
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @elseif($activeTab === 'availability')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {{-- Weekly Working Hours --}}
            <div class="lg:col-span-7 space-y-6">
                <div class="bg-white rounded-3xl p-6 border border-[#123F3B]/10 shadow-sm">
                    <h2 class="text-lg font-bold text-[#123F3B]">{{ $editingAvailabilityId ? 'Edit Working Hours' : 'Add Weekly Working Hours' }}</h2>
                    <p class="text-xs text-[#263632]/70 mt-1">Configure working days, consultation duration, breaks, and daily limits ({{ config('app.timezone', 'UTC') }}).</p>

                    <form wire:submit="saveAvailability" class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Day of Week *</label>
                            <select wire:model="avail_day_of_week" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-3.5 py-2 text-sm">
                                @foreach(\App\Models\DoctorAvailability::DAYS as $num => $name)
                                    <option value="{{ $num }}">{{ $name }}</option>
                                @endforeach
                            </select>
                            @error('avail_day_of_week') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Consultation Duration *</label>
                            <select wire:model="avail_slot_duration" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-3.5 py-2 text-sm">
                                @foreach([15, 20, 30, 45, 60] as $mins)
                                    <option value="{{ $mins }}">{{ $mins }} minutes</option>
                                @endforeach
                            </select>
                            @error('avail_slot_duration') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Start Time *</label>
                            <input type="time" wire:model="avail_start_time" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-3.5 py-2 text-sm">
                            @error('avail_start_time') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">End Time *</label>
                            <input type="time" wire:model="avail_end_time" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-3.5 py-2 text-sm">
                            @error('avail_end_time') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Break Between Slots (mins)</label>
                            <input type="number" wire:model="avail_break_minutes" min="0" max="60" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-3.5 py-2 text-sm">
                            @error('avail_break_minutes') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Max Appointments / Day (Optional)</label>
                            <input type="number" wire:model="avail_max_appointments" min="1" max="100" placeholder="Unlimited" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-3.5 py-2 text-sm">
                            @error('avail_max_appointments') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                            @if($editingAvailabilityId)
                                <button type="button" wire:click="cancelEditAvailability" class="px-4 py-2 rounded-xl border border-[#123F3B]/20 text-xs font-semibold text-[#123F3B] cursor-pointer">Cancel</button>
                            @endif
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#123F3B] text-white text-xs font-semibold hover:bg-[#16766D] cursor-pointer">
                                {{ $editingAvailabilityId ? 'Update Schedule' : 'Add Schedule' }}
                            </button>
                        </div>
                    </form>
                </div>

                <div class="bg-white rounded-3xl p-6 border border-[#123F3B]/10 shadow-sm">
                    <h3 class="text-sm font-bold text-[#123F3B] mb-3">Configured Weekly Schedule</h3>
                    @forelse($availabilities as $avail)
                        <div class="flex flex-wrap items-center justify-between gap-3 py-3 border-b border-[#123F3B]/10 last:border-0 text-xs">
                            <div>
                                <span class="font-bold text-[#123F3B]">{{ $avail->day_name }}</span>
                                <span class="ml-2 text-[#16766D] font-semibold">{{ $avail->start_time }} – {{ $avail->end_time }}</span>
                                <span class="ml-2 text-[#263632]/70">({{ $avail->slot_duration_minutes }}m slot, {{ $avail->break_minutes }}m break{{ $avail->max_appointments ? ', max ' . $avail->max_appointments . '/day' : '' }})</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <button type="button" wire:click="toggleAvailability({{ $avail->id }})" class="px-2.5 py-1 rounded-lg border text-[11px] font-semibold cursor-pointer {{ $avail->is_active ? 'border-[#16766D]/30 text-[#16766D]' : 'border-stone-300 text-stone-500' }}">
                                    {{ $avail->is_active ? 'Active' : 'Paused' }}
                                </button>
                                <button type="button" wire:click="editAvailability({{ $avail->id }})" class="px-2.5 py-1 rounded-lg bg-[#F7F5EF] text-[#123F3B] text-[11px] font-semibold cursor-pointer">Edit</button>
                                <button type="button" wire:click="deleteAvailability({{ $avail->id }})" class="px-2.5 py-1 rounded-lg bg-red-50 text-red-700 text-[11px] font-semibold cursor-pointer">Delete</button>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-[#263632]/70">No custom weekly schedule configured yet (default 16:00–20:00 slots apply until you add your hours).</p>
                    @endforelse
                </div>
            </div>

            {{-- Holidays & Unavailable Dates --}}
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-3xl p-6 border border-[#123F3B]/10 shadow-sm">
                    <h2 class="text-lg font-bold text-[#123F3B]">Holidays & Unavailable Dates</h2>
                    <p class="text-xs text-[#263632]/70 mt-1">Block specific dates for holidays or clinic closures.</p>

                    <form wire:submit="addUnavailability" class="mt-4 space-y-3">
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Date *</label>
                            <input type="date" wire:model="unavailable_date" min="{{ now(config('app.timezone', 'UTC'))->format('Y-m-d') }}" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-3.5 py-2 text-sm">
                            @error('unavailable_date') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Reason (Optional)</label>
                            <input type="text" wire:model="unavailable_reason" placeholder="e.g. Eid Holiday, Conference" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-3.5 py-2 text-sm">
                        </div>
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-[#123F3B] text-white text-xs font-semibold hover:bg-[#16766D] cursor-pointer">
                            Mark Date Unavailable
                        </button>
                    </form>

                    <div class="mt-5 pt-4 border-t border-[#123F3B]/10 space-y-2">
                        @forelse($unavailabilities as $unavail)
                            <div class="flex items-center justify-between text-xs py-1.5">
                                <div>
                                    <span class="font-semibold text-[#123F3B]">{{ $unavail->unavailable_date->format('M d, Y') }}</span>
                                    <span class="text-[#263632]/70 ml-1">&mdash; {{ $unavail->reason }}</span>
                                </div>
                                <button type="button" wire:click="removeUnavailability({{ $unavail->id }})" class="text-red-600 font-semibold hover:underline cursor-pointer">Remove</button>
                            </div>
                        @empty
                            <p class="text-xs text-[#263632]/65">No blocked dates.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @elseif($activeTab === 'profile')
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#123F3B]/10 shadow-sm">
            <form wire:submit="updateProfile" class="space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1.5">Phone Number *</label>
                        <input type="text" wire:model="phone" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                        @error('phone') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1.5">WhatsApp Number (digits, e.g. 923001234567)</label>
                        <input type="text" wire:model="whatsapp" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                        @error('whatsapp') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1.5">City *</label>
                        <select wire:model="city" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                            @foreach($cities as $c)
                                <option value="{{ $c }}">{{ $c }}</option>
                            @endforeach
                        </select>
                        @error('city') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1.5">Clinic Name *</label>
                        <input type="text" wire:model="clinic_name" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                        @error('clinic_name') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1.5">Clinic Address *</label>
                        <input type="text" wire:model="clinic_address" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                        @error('clinic_address') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1.5">Areas of Practice (comma-separated) *</label>
                        <input type="text" wire:model="areas_of_practice" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                        @error('areas_of_practice') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1.5">Consultation Availability *</label>
                        <input type="text" wire:model="consultation_availability" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                        @error('consultation_availability') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1.5">Fee (PKR)</label>
                            <input type="number" wire:model="consultation_fee" min="0" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                            @error('consultation_fee') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1.5">Experience (Years) *</label>
                            <input type="number" wire:model="experience_years" min="0" max="70" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                            @error('experience_years') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1.5">Practitioner Bio</label>
                        <textarea wire:model="bio" rows="3" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]"></textarea>
                        @error('bio') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="pt-3 border-t border-[#123F3B]/10 flex justify-end">
                    <button type="submit" class="px-6 py-3 rounded-xl bg-[#123F3B] text-white text-sm font-semibold hover:bg-[#16766D] transition-colors cursor-pointer">
                        Save Practice Profile
                    </button>
                </div>
            </form>
        </div>
    @elseif($activeTab === 'verification')
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-5 space-y-5">
                <div class="bg-white rounded-3xl p-6 border border-[#123F3B]/10 shadow-sm space-y-4">
                    <h2 class="text-lg font-bold text-[#123F3B]">NCH Verification Status</h2>

                    <dl class="space-y-3 text-sm">
                        <div>
                            <dt class="text-xs text-[#263632]/65">Current Status</dt>
                            <dd class="font-semibold text-[#123F3B] mt-0.5">{{ str_replace('_', ' ', ucfirst($doctor->nch_verification_status)) }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-[#263632]/65">Submitted NCH Registration No.</dt>
                            <dd class="font-mono font-semibold text-[#123F3B] mt-0.5">{{ $doctor->nch_registration_number }}</dd>
                        </div>
                        @if($doctor->nch_submitted_at)
                            <div>
                                <dt class="text-xs text-[#263632]/65">Last Submitted</dt>
                                <dd class="text-[#263632]">{{ $doctor->nch_submitted_at->format('M d, Y h:i A') }}</dd>
                            </div>
                        @endif
                        @if($doctor->nch_reviewed_at)
                            <div>
                                <dt class="text-xs text-[#263632]/65">Last Reviewed</dt>
                                <dd class="text-[#263632]">{{ $doctor->nch_reviewed_at->format('M d, Y h:i A') }}</dd>
                            </div>
                        @endif
                        @if($doctor->nch_review_reason)
                            <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200">
                                <dt class="text-xs font-semibold text-amber-900">Admin Review Feedback</dt>
                                <dd class="text-xs text-amber-800 mt-1">{{ $doctor->nch_review_reason }}</dd>
                            </div>
                        @endif
                    </dl>

                    <div class="pt-4 border-t border-[#123F3B]/10">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-[#16766D] mb-2.5">Submitted Documents ({{ $documents->count() }})</h3>
                        @forelse($documents as $doc)
                            <div class="flex items-center justify-between py-2 border-b border-[#123F3B]/10 last:border-0 text-xs">
                                <div>
                                    <div class="font-semibold text-[#123F3B]">{{ $doc->type_label }}</div>
                                    <div class="text-[#263632]/65">{{ $doc->original_name }}</div>
                                </div>
                                <a href="{{ route('verification.documents.download', $doc) }}" class="px-3 py-1.5 rounded-lg bg-[#F7F5EF] text-[#123F3B] font-semibold hover:bg-[#123F3B] hover:text-white transition-colors">
                                    Download
                                </a>
                            </div>
                        @empty
                            <p class="text-xs text-[#263632]/65">No verification documents uploaded yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-[#123F3B]/10 shadow-sm">
                <h2 class="text-lg font-bold text-[#123F3B]">
                    {{ in_array($doctor->nch_verification_status, ['rejected', 'more_info_required'], true) ? 'Resubmit NCH Verification Documents' : 'Submit NCH Verification Documents' }}
                </h2>
                <p class="text-xs text-[#263632]/70 mt-1">
                    Upload clear PDF, JPG, or PNG copies (max 4 MB each). Documents are stored privately and visible only to you and authorized administrators.
                </p>

                @if($doctor->isNchVerified())
                    <div class="mt-6 p-4 rounded-2xl bg-[#16766D]/10 border border-[#16766D]/25 text-sm text-[#123F3B]">
                        Your NCH registration is verified. No further document submission is required.
                    </div>
                @else
                    <form wire:submit="submitVerification" class="mt-5 space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">NCH Registration Number *</label>
                            <input type="text" wire:model="nch_registration_number" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                            @error('nch_registration_number') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">NCH Registration Certificate (PDF, JPG, PNG) *</label>
                            <input type="file" wire:model="nch_certificate" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs text-[#263632] file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#123F3B] file:text-white hover:file:bg-[#16766D]">
                            @error('nch_certificate') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Qualification Certificate (Optional — PDF, JPG, PNG)</label>
                            <input type="file" wire:model="qualification_certificate" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs text-[#263632] file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#F7F5EF] file:text-[#123F3B] hover:file:bg-[#123F3B]/10">
                            @error('qualification_certificate') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Additional Supporting Document (Optional — PDF, JPG, PNG)</label>
                            <input type="file" wire:model="supporting_document" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs text-[#263632] file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#F7F5EF] file:text-[#123F3B] hover:file:bg-[#123F3B]/10">
                            @error('supporting_document') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="pt-3 border-t border-[#123F3B]/10 flex justify-end">
                            <button type="submit" wire:loading.attr="disabled" class="px-6 py-3 rounded-xl bg-[#123F3B] text-white text-sm font-semibold hover:bg-[#16766D] transition-colors cursor-pointer">
                                <span wire:loading.remove>Submit for Verification</span>
                                <span wire:loading>Uploading...</span>
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @elseif($activeTab === 'reviews')
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#123F3B]/10 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-[#123F3B]/10 pb-5">
                <div>
                    <h2 class="text-lg font-bold text-[#123F3B]">Patient Ratings & Approved Reviews</h2>
                    <p class="text-xs text-[#263632]/70 mt-1">Read-only summary of approved patient feedback. Review moderation is handled by HOMEOCARE administrators.</p>
                </div>
                <div class="bg-[#F7F5EF] px-5 py-3 rounded-2xl border border-[#123F3B]/10 text-center">
                    <div class="text-2xl font-bold text-[#123F3B]">{{ number_format($averageRating, 1) }} / 5.0</div>
                    <div class="text-xs text-[#16766D] font-semibold">{{ $totalReviews }} approved {{ Str::plural('review', $totalReviews) }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-4 space-y-2">
                    @foreach($ratingDistribution as $star => $dist)
                        <div class="flex items-center gap-3 text-xs">
                            <span class="w-10 font-semibold text-[#123F3B]">{{ $star }} ★</span>
                            <div class="flex-1 h-2.5 rounded-full bg-[#F7F5EF] overflow-hidden">
                                <div class="h-full bg-[#C5A66A] rounded-full" style="width: {{ $dist['percent'] }}%"></div>
                            </div>
                            <span class="w-8 text-right text-[#263632]/70">{{ $dist['count'] }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="lg:col-span-8 space-y-4">
                    @forelse($approvedReviews as $rev)
                        <div class="p-4 rounded-2xl bg-[#F7F5EF]/60 border border-[#123F3B]/10 space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-[#123F3B]">{{ $rev->public_author_name }} &bull; {{ $rev->rating }} ★</span>
                                <span class="text-[#263632]/65">{{ $rev->created_at->format('M d, Y') }}</span>
                            </div>
                            @if($rev->title)
                                <div class="text-sm font-semibold text-[#123F3B]">{{ $rev->title }}</div>
                            @endif
                            <p class="text-sm text-[#263632]/85">{{ $rev->comment }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-[#263632]/70">No approved reviews yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @elseif($activeTab === 'subscription')
        {{-- Subscription & Manual Payment Section --}}
        <div class="space-y-6">
            {{-- Current Subscription Summary --}}
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#123F3B]/10 shadow-sm">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-[#123F3B]/10 pb-5">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-widest text-[#16766D]">Membership</span>
                        <h2 class="text-xl font-bold text-[#123F3B] mt-1">
                            {{ $currentSubscription?->plan?->name ?? 'No Active Subscription' }}
                        </h2>
                        @if($currentSubscription)
                            <p class="text-xs text-[#263632]/75 mt-1">
                                Valid from <strong>{{ $currentSubscription->starts_at->format('M d, Y') }}</strong>
                                to <strong>{{ $currentSubscription->ends_at->format('M d, Y') }}</strong>
                                &bull; <strong>{{ $currentSubscription->remainingDays() }}</strong> {{ Str::plural('day', $currentSubscription->remainingDays()) }} remaining
                            </p>
                        @else
                            <p class="text-xs text-[#263632]/75 mt-1">Choose a plan below to start a free trial (if eligible) or submit a manual payment.</p>
                        @endif
                    </div>

                    <div>
                        @if($currentSubscription && $currentSubscription->isCurrentlyValid())
                            <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold {{ $currentSubscription->is_trial ? 'bg-[#C5A66A]/25 text-[#123F3B]' : 'bg-[#16766D]/15 text-[#16766D]' }}">
                                {{ $currentSubscription->is_trial ? 'Free Trial Active' : 'Active Subscription' }}
                            </span>
                        @elseif($currentSubscription && $currentSubscription->status === 'expired')
                            <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                Expired — Renewal Required
                            </span>
                        @else
                            <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-stone-100 text-stone-700">
                                Inactive
                            </span>
                        @endif
                    </div>
                </div>

                @if($currentSubscription && !empty($currentSubscription->plan?->features))
                    <div class="mt-4">
                        <span class="text-xs font-semibold text-[#123F3B] block mb-2">Included Features:</span>
                        <div class="flex flex-wrap gap-2">
                            @foreach($currentSubscription->plan->features as $feat)
                                <span class="px-3 py-1 rounded-lg bg-[#F7F5EF] text-xs text-[#123F3B] font-medium">{{ $feat }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Available Plans --}}
            @if($availablePlans->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @foreach($availablePlans as $plan)
                        <div class="bg-white rounded-2xl p-6 border border-[#123F3B]/10 shadow-sm flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-base font-bold text-[#123F3B]">{{ $plan->name }}</h3>
                                    @if($plan->trial_eligible)
                                        <span class="text-[10px] font-semibold uppercase px-2 py-0.5 rounded-full bg-[#C5A66A]/25 text-[#123F3B]">{{ $plan->trial_days }}d Trial</span>
                                    @endif
                                </div>
                                <p class="text-2xl font-bold text-[#16766D] mt-2">PKR {{ number_format($plan->price_pkr) }} <span class="text-xs font-normal text-[#263632]/70">/ {{ $plan->duration_days }} days</span></p>
                                @if($plan->description)
                                    <p class="text-xs text-[#263632]/75 mt-2">{{ $plan->description }}</p>
                                @endif
                                @if(!empty($plan->features))
                                    <ul class="mt-3 space-y-1 text-xs text-[#263632]/85">
                                        @foreach($plan->features as $f)
                                            <li>&bull; {{ $f }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>

                            <div class="mt-5 pt-4 border-t border-[#123F3B]/10 flex flex-col gap-2">
                                @if(app(\App\Services\SubscriptionService::class)->canStartTrial($doctor, $plan))
                                    <button type="button" wire:click="startTrial({{ $plan->id }})" class="w-full py-2 rounded-xl bg-[#C5A66A] text-[#123F3B] text-xs font-semibold hover:bg-[#d3b67c] cursor-pointer">
                                        Start {{ $plan->trial_days }}-Day Free Trial
                                    </button>
                                @endif
                                <button type="button" wire:click="$set('selectedPlanId', {{ $plan->id }})" class="w-full py-2 rounded-xl border border-[#123F3B]/20 text-xs font-semibold text-[#123F3B] hover:bg-[#F7F5EF] cursor-pointer">
                                    Select for Payment
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Manual Payment Submission & Instructions --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-[#123F3B]/10 shadow-sm space-y-4">
                    <h3 class="text-lg font-bold text-[#123F3B]">Payment & Renewal Instructions</h3>
                    <p class="text-xs text-[#263632]/75">Transfer the exact plan fee to any active HOMEOCARE Pakistan account below, then submit your transaction reference and receipt.</p>

                    @forelse($paymentMethods as $pm)
                        <div class="p-3.5 rounded-2xl bg-[#F7F5EF]/70 border border-[#123F3B]/10 text-xs space-y-1">
                            <div class="font-bold text-[#123F3B]">{{ $pm->name }}</div>
                            @if($pm->account_title)<div><strong>Title:</strong> {{ $pm->account_title }}</div>@endif
                            @if($pm->account_number)<div class="font-mono"><strong>Account / IBAN:</strong> {{ $pm->account_number }}</div>@endif
                            @if($pm->instructions)<div class="text-[#263632]/75">{{ $pm->instructions }}</div>@endif
                        </div>
                    @empty
                        <p class="text-xs text-[#263632]/65">No payment methods configured by administrator yet.</p>
                    @endforelse
                </div>

                <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-[#123F3B]/10 shadow-sm">
                    <h3 class="text-lg font-bold text-[#123F3B]">Submit Manual Payment Proof</h3>
                    <form wire:submit="submitSubscriptionPayment" class="mt-4 space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-[#123F3B] mb-1">Subscription Plan *</label>
                                <select wire:model="selectedPlanId" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-3.5 py-2.5 text-sm">
                                    <option value="">Select Plan</option>
                                    @foreach($availablePlans as $plan)
                                        <option value="{{ $plan->id }}">{{ $plan->name }} (PKR {{ number_format($plan->price_pkr) }})</option>
                                    @endforeach
                                </select>
                                @error('selectedPlanId') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#123F3B] mb-1">Payment Method *</label>
                                <select wire:model="selectedPaymentMethod" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-3.5 py-2.5 text-sm">
                                    @foreach($paymentMethods as $pm)
                                        <option value="{{ $pm->name }}">{{ $pm->name }}</option>
                                    @endforeach
                                </select>
                                @error('selectedPaymentMethod') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Transaction Reference / TID *</label>
                            <input type="text" wire:model="transactionReference" placeholder="e.g. TXN-99887766" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-3.5 py-2.5 text-sm">
                            @error('transactionReference') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Payment Receipt / Screenshot (PDF, JPG, PNG, max 4MB) *</label>
                            <input type="file" wire:model="paymentProof" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs text-[#263632] file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#123F3B] file:text-white">
                            @error('paymentProof') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="submit" wire:loading.attr="disabled" class="px-6 py-3 rounded-xl bg-[#123F3B] text-white text-sm font-semibold hover:bg-[#16766D] cursor-pointer">
                                Submit Payment Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Payment History --}}
            <div class="bg-white rounded-2xl border border-[#123F3B]/10 shadow-sm overflow-x-auto">
                <div class="px-6 py-4 border-b border-[#123F3B]/10">
                    <h3 class="text-sm font-bold text-[#123F3B]">Payment History</h3>
                </div>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#123F3B]/10 bg-[#F7F5EF]/70 text-[11px] font-semibold uppercase tracking-wider text-[#123F3B]/75">
                            <th class="py-3 px-4">Plan & Method</th>
                            <th class="py-3 px-4">Amount</th>
                            <th class="py-3 px-4">Reference</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Proof</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#123F3B]/10 text-xs">
                        @forelse($paymentHistory as $pay)
                            <tr>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-[#123F3B]">{{ $pay->plan?->name ?? 'Plan' }}</div>
                                    <div class="text-[#263632]/70">{{ $pay->payment_method }} &bull; {{ $pay->created_at->format('M d, Y') }}</div>
                                </td>
                                <td class="py-3 px-4 font-semibold text-[#123F3B]">PKR {{ number_format($pay->amount_pkr) }}</td>
                                <td class="py-3 px-4 font-mono">{{ $pay->transaction_reference }}</td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 rounded-full font-semibold {{ $pay->status === 'approved' ? 'bg-[#16766D]/15 text-[#16766D]' : ($pay->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800') }}">
                                        {{ ucfirst($pay->status) }}
                                    </span>
                                    @if($pay->rejection_reason)
                                        <div class="text-red-700 mt-1">{{ $pay->rejection_reason }}</div>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <a href="{{ route('payment.proofs.download', $pay) }}" class="px-3 py-1 rounded-lg bg-[#F7F5EF] text-[#123F3B] font-semibold hover:bg-[#123F3B] hover:text-white">Download</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-[#263632]/65">No payment submissions yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @elseif($activeTab === 'finance')
        <div class="space-y-6">
            {{-- Financial Reports --}}
            <div class="bg-white rounded-3xl p-6 border border-[#123F3B]/10 shadow-sm space-y-4">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-[#123F3B]">Clinic Financial Report</h2>
                        <p class="text-xs text-[#263632]/70">Period: {{ $financeReport['start_date'] }} to {{ $financeReport['end_date'] }} (Booked fees vs. actual received cashflow)</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        @foreach(['daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly', 'custom' => 'Custom'] as $pKey => $pLabel)
                            <button type="button" wire:click="$set('reportPeriod', '{{ $pKey }}')" class="px-3 py-1.5 rounded-lg text-xs font-semibold cursor-pointer {{ $reportPeriod === $pKey ? 'bg-[#123F3B] text-white' : 'bg-[#F7F5EF] text-[#123F3B]' }}">
                                {{ $pLabel }}
                            </button>
                        @endforeach
                    </div>
                </div>

                @if($reportPeriod === 'custom')
                    <div class="flex flex-wrap items-end gap-3 bg-[#F7F5EF]/60 p-3 rounded-xl">
                        <div>
                            <label class="block text-[11px] font-semibold text-[#123F3B] mb-1">From Date</label>
                            <input type="date" wire:model.live="reportFromDate" class="px-3 py-1.5 rounded-lg border border-[#123F3B]/20 text-xs bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-[#123F3B] mb-1">To Date</label>
                            <input type="date" wire:model.live="reportToDate" class="px-3 py-1.5 rounded-lg border border-[#123F3B]/20 text-xs bg-white">
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3">
                    <div class="p-3.5 rounded-2xl bg-[#F7F5EF]/70 border border-[#123F3B]/10">
                        <span class="text-[11px] text-[#263632]/65 block">Booked Fees</span>
                        <p class="text-sm font-bold text-[#123F3B] mt-1">PKR {{ number_format($financeReport['total_consultation_fees'], 0) }}</p>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-[#16766D]/10 border border-[#16766D]/20">
                        <span class="text-[11px] text-[#16766D] block">Amount Received</span>
                        <p class="text-sm font-bold text-[#16766D] mt-1">PKR {{ number_format($financeReport['total_amount_received'], 0) }}</p>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-amber-50 border border-amber-200">
                        <span class="text-[11px] text-amber-800 block">Outstanding</span>
                        <p class="text-sm font-bold text-amber-800 mt-1">PKR {{ number_format($financeReport['outstanding_balances'], 0) }}</p>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-red-50 border border-red-200">
                        <span class="text-[11px] text-red-700 block">Expenses</span>
                        <p class="text-sm font-bold text-red-700 mt-1">PKR {{ number_format($financeReport['total_expenses'], 0) }}</p>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-[#123F3B] text-white">
                        <span class="text-[11px] text-white/75 block">Net Clinic Income</span>
                        <p class="text-sm font-bold mt-1">PKR {{ number_format($financeReport['net_clinic_income'], 0) }}</p>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-[#F7F5EF]/70 border border-[#123F3B]/10">
                        <span class="text-[11px] text-[#263632]/65 block">Paid Consults</span>
                        <p class="text-sm font-bold text-[#123F3B] mt-1">{{ $financeReport['paid_consultations_count'] }}</p>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-[#F7F5EF]/70 border border-[#123F3B]/10">
                        <span class="text-[11px] text-[#263632]/65 block">Pending Payments</span>
                        <p class="text-sm font-bold text-amber-700 mt-1">{{ $financeReport['pending_payments_count'] }}</p>
                    </div>
                </div>
            </div>

            {{-- Record Payment & Record Expense Forms --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <form wire:submit="recordClinicPayment" class="bg-white rounded-3xl p-6 border border-[#123F3B]/10 shadow-sm space-y-4">
                    <h3 class="text-base font-bold text-[#123F3B]">Record Patient Consultation Payment</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Link Appointment (Optional)</label>
                            <select wire:model.live="payAppointmentId" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs bg-white">
                                <option value="">— Walk-in / Manual Patient Entry —</option>
                                @foreach($doctorAppointmentsForBilling as $apptOption)
                                    <option value="{{ $apptOption->id }}">
                                        {{ $apptOption->patient_name }} &bull; {{ $apptOption->preferred_date->format('M d, Y') }} ({{ ucfirst($apptOption->status) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('payAppointmentId') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Patient Name</label>
                            <input type="text" wire:model="payPatientName" placeholder="Patient full name" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                            @error('payPatientName') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Total Consultation Fee (PKR)</label>
                            <input type="number" step="0.01" min="1" wire:model="payTotalFee" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                            @error('payTotalFee') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Amount Paid Now (PKR)</label>
                            <input type="number" step="0.01" min="0" wire:model="payAmountPaid" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                            @error('payAmountPaid') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Payment Method</label>
                            <select wire:model="payMethod" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs bg-white">
                                @foreach(\App\Models\ClinicPayment::METHODS as $method)
                                    <option value="{{ $method }}">{{ $method }}</option>
                                @endforeach
                            </select>
                            @error('payMethod') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Payment Date</label>
                            <input type="date" wire:model="payDate" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                            @error('payDate') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Transaction Reference (Optional)</label>
                            <input type="text" wire:model="payTransactionRef" placeholder="e.g. TXN-98421" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Notes (Optional)</label>
                            <input type="text" wire:model="payNotes" placeholder="Billing notes" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                        </div>
                    </div>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#16766D] text-white text-xs font-semibold hover:bg-[#123F3B] cursor-pointer">
                        Record Payment & Generate Receipt
                    </button>
                </form>

                <form wire:submit="saveClinicExpense" class="bg-white rounded-3xl p-6 border border-[#123F3B]/10 shadow-sm space-y-4">
                    <h3 class="text-base font-bold text-[#123F3B]">Record Clinic Expense</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Expense Title</label>
                            <input type="text" wire:model="expenseTitle" placeholder="e.g. Monthly Clinic Rent" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                            @error('expenseTitle') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Category</label>
                            <select wire:model="expenseCategory" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs bg-white">
                                @foreach(\App\Models\ClinicExpense::CATEGORIES as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('expenseCategory') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Amount (PKR)</label>
                            <input type="number" step="0.01" min="1" wire:model="expenseAmount" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                            @error('expenseAmount') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Expense Date</label>
                            <input type="date" wire:model="expenseDate" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                            @error('expenseDate') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Payment Method</label>
                            <select wire:model="expenseMethod" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs bg-white">
                                @foreach(\App\Models\ClinicExpense::METHODS as $method)
                                    <option value="{{ $method }}">{{ $method }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Description (Optional)</label>
                            <input type="text" wire:model="expenseDescription" placeholder="Supplier or details" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                        </div>
                    </div>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#123F3B] text-white text-xs font-semibold hover:bg-[#16766D] cursor-pointer">
                        Save Clinic Expense
                    </button>
                </form>
            </div>

            {{-- Installment Update Inline Panel --}}
            @if($installmentPaymentId)
                <div class="bg-[#F7F5EF] border border-[#C5A66A] rounded-2xl p-4 flex flex-col sm:flex-row sm:items-end gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1">Additional Payment (PKR)</label>
                        <input type="number" step="0.01" min="1" wire:model="installmentAmount" class="px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs bg-white">
                        @error('installmentAmount') <span class="block text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1">Method</label>
                        <select wire:model="installmentMethod" class="px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs bg-white">
                            @foreach(\App\Models\ClinicPayment::METHODS as $method)
                                <option value="{{ $method }}">{{ $method }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button type="button" wire:click="addPaymentInstallment" class="px-4 py-2 rounded-xl bg-[#16766D] text-white text-xs font-semibold cursor-pointer">Update Balance</button>
                        <button type="button" wire:click="$set('installmentPaymentId', null)" class="px-4 py-2 rounded-xl bg-white border border-[#123F3B]/20 text-xs font-semibold cursor-pointer">Cancel</button>
                    </div>
                </div>
            @endif

            {{-- Patient Payment Transactions Table --}}
            <div class="bg-white rounded-3xl border border-[#123F3B]/10 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-[#123F3B]/10 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <h3 class="text-base font-bold text-[#123F3B]">Patient Payment Tracking</h3>
                    <div class="flex flex-wrap gap-2">
                        <input type="text" wire:model.live.debounce.300ms="financeSearch" placeholder="Search patient / receipt..." class="px-3 py-1.5 rounded-xl border border-[#123F3B]/20 text-xs">
                        <select wire:model.live="financeStatusFilter" class="px-3 py-1.5 rounded-xl border border-[#123F3B]/20 text-xs bg-white">
                            <option value="">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="partially_paid">Partially Paid</option>
                            <option value="paid">Paid</option>
                            <option value="refunded">Refunded</option>
                        </select>
                        <select wire:model.live="financeMethodFilter" class="px-3 py-1.5 rounded-xl border border-[#123F3B]/20 text-xs bg-white">
                            <option value="">All Methods</option>
                            @foreach(\App\Models\ClinicPayment::METHODS as $method)
                                <option value="{{ $method }}">{{ $method }}</option>
                            @endforeach
                        </select>
                        <input type="date" wire:model.live="financeDateFilter" class="px-3 py-1.5 rounded-xl border border-[#123F3B]/20 text-xs">
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#123F3B]/10 bg-[#F7F5EF]/70 text-[11px] font-semibold uppercase tracking-wider text-[#123F3B]/75">
                                <th class="py-3 px-4">Receipt & Date</th>
                                <th class="py-3 px-4">Patient</th>
                                <th class="py-3 px-4">Fee / Paid / Balance</th>
                                <th class="py-3 px-4">Method</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#123F3B]/10 text-xs">
                            @forelse($clinicPayments as $pay)
                                <tr>
                                    <td class="py-3 px-4">
                                        <div class="font-mono font-semibold text-[#123F3B]">{{ $pay->receipt_number }}</div>
                                        <div class="text-[#263632]/70">{{ $pay->payment_date->format('M d, Y') }}</div>
                                    </td>
                                    <td class="py-3 px-4 font-semibold text-[#123F3B]">{{ $pay->patient_name }}</td>
                                    <td class="py-3 px-4">
                                        <div>Fee: <strong>PKR {{ number_format($pay->total_fee, 2) }}</strong></div>
                                        <div class="text-[#16766D]">Paid: PKR {{ number_format($pay->amount_paid, 2) }}</div>
                                        @if((float) $pay->remaining_balance > 0)
                                            <div class="text-amber-700 font-semibold">Due: PKR {{ number_format($pay->remaining_balance, 2) }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4">
                                        <div>{{ $pay->payment_method }}</div>
                                        @if($pay->transaction_reference)
                                            <div class="font-mono text-[11px] text-[#263632]/70">{{ $pay->transaction_reference }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="px-2.5 py-1 rounded-full font-semibold {{ $pay->status === 'paid' ? 'bg-[#16766D]/15 text-[#16766D]' : ($pay->status === 'refunded' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800') }}">
                                            {{ str_replace('_', ' ', ucfirst($pay->status)) }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                                        <a href="{{ route('clinic.receipts.print', $pay) }}" target="_blank" class="inline-block px-2.5 py-1 rounded-lg bg-[#F7F5EF] text-[#123F3B] font-semibold hover:bg-[#123F3B] hover:text-white">Print Receipt</a>
                                        @if(in_array($pay->status, ['pending', 'partially_paid']))
                                            <button type="button" wire:click="openInstallmentForm({{ $pay->id }})" class="px-2.5 py-1 rounded-lg bg-[#16766D] text-white font-semibold cursor-pointer">Add Payment</button>
                                        @endif
                                        @if($pay->status !== 'refunded')
                                            <button type="button" wire:click="refundClinicPayment({{ $pay->id }})" class="px-2.5 py-1 rounded-lg bg-red-50 text-red-700 font-semibold cursor-pointer">Refund</button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-[#263632]/65">No clinic payment records match the current filters.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Clinic Expenses Table --}}
            <div class="bg-white rounded-3xl border border-[#123F3B]/10 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-[#123F3B]/10">
                    <h3 class="text-base font-bold text-[#123F3B]">Recorded Clinic Expenses</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#123F3B]/10 bg-[#F7F5EF]/70 text-[11px] font-semibold uppercase tracking-wider text-[#123F3B]/75">
                                <th class="py-3 px-4">Date</th>
                                <th class="py-3 px-4">Title & Description</th>
                                <th class="py-3 px-4">Category</th>
                                <th class="py-3 px-4">Method</th>
                                <th class="py-3 px-4">Amount</th>
                                <th class="py-3 px-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#123F3B]/10 text-xs">
                            @forelse($clinicExpenses as $exp)
                                <tr>
                                    <td class="py-3 px-4 text-[#263632]/75">{{ $exp->expense_date->format('M d, Y') }}</td>
                                    <td class="py-3 px-4">
                                        <div class="font-semibold text-[#123F3B]">{{ $exp->title }}</div>
                                        @if($exp->description)
                                            <div class="text-[#263632]/70">{{ $exp->description }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4">{{ $exp->category }}</td>
                                    <td class="py-3 px-4">{{ $exp->payment_method }}</td>
                                    <td class="py-3 px-4 font-bold text-red-700">PKR {{ number_format($exp->amount, 2) }}</td>
                                    <td class="py-3 px-4 text-right">
                                        <button type="button" wire:click="deleteClinicExpense({{ $exp->id }})" class="px-2.5 py-1 rounded-lg bg-red-50 text-red-700 font-semibold cursor-pointer">Delete</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-[#263632]/65">No clinic expenses recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @elseif($activeTab === 'daily')
        <div class="space-y-6">
            {{-- Daily Practice Filters --}}
            <div class="bg-white rounded-3xl p-5 border border-[#123F3B]/10 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-[#123F3B]">Daily Practice Overview</h2>
                    <p class="text-xs text-[#263632]/70">Track waiting, checked-in, completed visits, follow-ups, and collections by date and branch.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <input type="date" wire:model.live="dailyDateFilter" class="px-3 py-1.5 rounded-xl border border-[#123F3B]/20 text-xs">
                    @if(!$staffMember || !$staffMember->clinic_branch_id)
                        <select wire:model.live="dailyBranchFilter" class="px-3 py-1.5 rounded-xl border border-[#123F3B]/20 text-xs bg-white">
                            <option value="">All Branches</option>
                            @foreach($branches as $b)
                                <option value="{{ $b->id }}">{{ $b->name }} ({{ $b->city }})</option>
                            @endforeach
                        </select>
                    @endif
                </div>
            </div>

            {{-- Daily Practice KPIs --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl p-4 border border-[#123F3B]/10 shadow-sm">
                    <span class="text-xs text-[#263632]/65">Appointments</span>
                    <p class="text-xl font-bold text-[#123F3B] mt-1">{{ $dailyStats['todays_appointments'] }}</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-amber-200 shadow-sm">
                    <span class="text-xs text-amber-800">Waiting Patients</span>
                    <p class="text-xl font-bold text-amber-700 mt-1">{{ $dailyStats['waiting_patients'] }}</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-[#16766D]/25 shadow-sm">
                    <span class="text-xs text-[#16766D]">Checked-In Patients</span>
                    <p class="text-xl font-bold text-[#16766D] mt-1">{{ $dailyStats['checked_in_patients'] }}</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-[#123F3B]/10 shadow-sm">
                    <span class="text-xs text-[#263632]/65">Completed Consultations</span>
                    <p class="text-xl font-bold text-[#123F3B] mt-1">{{ $dailyStats['completed_consultations'] }}</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-red-200 shadow-sm">
                    <span class="text-xs text-red-700">Cancelled</span>
                    <p class="text-xl font-bold text-red-700 mt-1">{{ $dailyStats['cancelled_appointments'] }}</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-[#123F3B]/10 shadow-sm">
                    <span class="text-xs text-[#263632]/65">Upcoming Follow-Ups</span>
                    <p class="text-xl font-bold text-[#123F3B] mt-1">{{ $dailyStats['upcoming_follow_ups'] }}</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-[#16766D]/25 shadow-sm">
                    <span class="text-xs text-[#16766D]">Collections (Selected Day)</span>
                    <p class="text-xl font-bold text-[#16766D] mt-1">PKR {{ number_format($dailyStats['todays_collections'], 0) }}</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-amber-200 shadow-sm">
                    <span class="text-xs text-amber-800">Pending Patient Payments</span>
                    <p class="text-xl font-bold text-amber-700 mt-1">PKR {{ number_format($dailyStats['pending_patient_payments'], 0) }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                {{-- Daily Queue & Check-In --}}
                <div class="lg:col-span-7 bg-white rounded-3xl border border-[#123F3B]/10 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-[#123F3B]/10">
                        <h3 class="text-base font-bold text-[#123F3B]">Daily Patient Queue & Check-In</h3>
                    </div>
                    <div class="divide-y divide-[#123F3B]/10 text-xs">
                        @forelse($dailyAppointments as $da)
                            <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <div class="font-bold text-[#123F3B]">{{ $da->patient_name }}</div>
                                    <div class="text-[#263632]/70">
                                        {{ $da->preferred_time ?: '—' }}
                                        @if($da->branch) &bull; {{ $da->branch->name }} @endif
                                        @if($this->canDo('view_contacts')) &bull; {{ $da->patient_phone }} @endif
                                    </div>
                                    @if($da->checked_in_at)
                                        <span class="inline-block mt-1 px-2 py-0.5 rounded-full bg-[#16766D]/15 text-[#16766D] font-semibold">Checked in {{ $da->checked_in_at->format('h:i A') }}</span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-1 rounded-full font-semibold bg-[#F7F5EF] text-[#123F3B]">{{ ucfirst($da->status) }}</span>
                                    @if($this->canDo('checkin_patient') && in_array($da->status, ['requested', 'confirmed'], true) && !$da->checked_in_at)
                                        <button type="button" wire:click="checkInAppointment({{ $da->id }})" class="px-3 py-1.5 rounded-xl bg-[#16766D] text-white font-semibold cursor-pointer">
                                            Check In
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-[#263632]/65">No appointments scheduled for {{ $dailyDateFilter }}.</div>
                        @endforelse
                    </div>
                </div>

                {{-- Receptionist / Staff Quick Booking --}}
                @if($this->canDo('create_booking'))
                    <form wire:submit="createStaffBooking" class="lg:col-span-5 bg-white rounded-3xl p-6 border border-[#123F3B]/10 shadow-sm space-y-3">
                        <h3 class="text-base font-bold text-[#123F3B]">Register Walk-In / Phone Booking</h3>
                        <p class="text-xs text-[#263632]/70">Uses the clinic's live slot availability and double-booking protection.</p>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Patient Name *</label>
                            <input type="text" wire:model="staffBookPatientName" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                            @error('staffBookPatientName') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <div>
                                <label class="block text-xs font-semibold text-[#123F3B] mb-1">Phone *</label>
                                <input type="text" wire:model="staffBookPatientPhone" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                                @error('staffBookPatientPhone') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#123F3B] mb-1">Email (Optional)</label>
                                <input type="email" wire:model="staffBookPatientEmail" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                            </div>
                        </div>
                        @if($branches->isNotEmpty() && (!$staffMember || !$staffMember->clinic_branch_id))
                            <div>
                                <label class="block text-xs font-semibold text-[#123F3B] mb-1">Clinic Branch</label>
                                <select wire:model.live="staffBookBranchId" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs bg-white">
                                    <option value="">Main Clinic</option>
                                    @foreach($branches->where('is_active', true) as $b)
                                        <option value="{{ $b->id }}">{{ $b->name }} ({{ $b->city }})</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <div>
                                <label class="block text-xs font-semibold text-[#123F3B] mb-1">Date *</label>
                                <input type="date" wire:model.live="staffBookDate" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#123F3B] mb-1">Available Slot *</label>
                                <select wire:model="staffBookSlotStart" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs bg-white">
                                    <option value="">Select slot</option>
                                    @foreach($staffBookAvailableSlots as $slot)
                                        <option value="{{ $slot['start'] }}">{{ $slot['label'] }}</option>
                                    @endforeach
                                </select>
                                @error('staffBookSlotStart') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-[#16766D] text-white text-xs font-semibold hover:bg-[#123F3B] cursor-pointer">
                            Confirm Booking
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @elseif($activeTab === 'branches')
        <div class="space-y-6">
            @if(!$canMultiBranch)
                <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 text-xs text-amber-900">
                    <strong>Subscription Upgrade Required:</strong> Multi-Branch Management is gated on your current plan. Visit the Subscription tab to upgrade.
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <form wire:submit="saveBranch" class="lg:col-span-5 bg-white rounded-3xl p-6 border border-[#123F3B]/10 shadow-sm space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-bold text-[#123F3B]">{{ $editingBranchId ? 'Edit Clinic Branch' : 'Add Clinic Branch' }}</h3>
                        @if($editingBranchId)
                            <button type="button" wire:click="resetBranchForm" class="text-xs underline text-[#16766D] cursor-pointer">Cancel</button>
                        @endif
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1">Branch / Clinic Name *</label>
                        <input type="text" wire:model="branchName" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                        @error('branchName') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">City *</label>
                            <select wire:model="branchCity" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs bg-white">
                                @foreach($cities as $c)
                                    <option value="{{ $c }}">{{ $c }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Contact Number *</label>
                            <input type="text" wire:model="branchContact" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                            @error('branchContact') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1">Address *</label>
                        <input type="text" wire:model="branchAddress" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                        @error('branchAddress') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1">Working Days *</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach(\App\Models\ClinicBranch::DAYS as $day)
                                <label class="inline-flex items-center gap-1 text-xs">
                                    <input type="checkbox" wire:model="branchWorkingDays" value="{{ $day }}" class="rounded text-[#16766D]">
                                    {{ substr($day, 0, 3) }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Opening Time *</label>
                            <input type="time" wire:model="branchOpeningTime" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Closing Time *</label>
                            <input type="time" wire:model="branchClosingTime" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                            @error('branchClosingTime') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Break Start</label>
                            <input type="time" wire:model="branchBreakStart" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Break End</label>
                            <input type="time" wire:model="branchBreakEnd" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                        </div>
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#123F3B] text-white text-xs font-semibold hover:bg-[#16766D] cursor-pointer">
                        {{ $editingBranchId ? 'Update Branch' : 'Create Branch' }}
                    </button>
                </form>

                <div class="lg:col-span-7 bg-white rounded-3xl border border-[#123F3B]/10 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-[#123F3B]/10">
                        <h3 class="text-base font-bold text-[#123F3B]">Clinic Branches</h3>
                    </div>
                    <div class="divide-y divide-[#123F3B]/10 text-xs">
                        @forelse($branches as $b)
                            <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <div class="font-bold text-[#123F3B]">{{ $b->name }} <span class="text-[#16766D]">({{ $b->city }})</span></div>
                                    <div class="text-[#263632]/75">{{ $b->address }} &bull; {{ $b->contact_number }}</div>
                                    <div class="text-[#263632]/65 mt-0.5">{{ $b->opening_time }} - {{ $b->closing_time }} &bull; {{ implode(', ', $b->working_days ?? []) }}</div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-1 rounded-full font-semibold {{ $b->is_active ? 'bg-[#16766D]/15 text-[#16766D]' : 'bg-stone-200 text-stone-700' }}">
                                        {{ $b->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                    <button type="button" wire:click="editBranch({{ $b->id }})" class="px-2.5 py-1 rounded-lg bg-[#F7F5EF] text-[#123F3B] font-semibold cursor-pointer">Edit</button>
                                    <button type="button" wire:click="toggleBranchStatus({{ $b->id }})" class="px-2.5 py-1 rounded-lg bg-[#123F3B] text-white font-semibold cursor-pointer">
                                        {{ $b->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-[#263632]/65">No branches added yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @elseif($activeTab === 'staff')
        <div class="space-y-6">
            @if(!$canClinicStaff)
                <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 text-xs text-amber-900">
                    <strong>Subscription Upgrade Required:</strong> Clinic Staff & Receptionist accounts require an eligible plan.
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <form wire:submit="saveStaff" class="lg:col-span-5 bg-white rounded-3xl p-6 border border-[#123F3B]/10 shadow-sm space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-bold text-[#123F3B]">{{ $editingStaffId ? 'Edit Staff Account' : 'Create Staff Account' }}</h3>
                        @if($editingStaffId)
                            <button type="button" wire:click="resetStaffForm" class="text-xs underline text-[#16766D] cursor-pointer">Cancel</button>
                        @endif
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1">Full Name *</label>
                        <input type="text" wire:model="staffName" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                        @error('staffName') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1">Login Email *</label>
                        <input type="email" wire:model="staffEmail" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                        @error('staffEmail') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1">Password {{ $editingStaffId ? '(Leave blank to keep current)' : '*' }}</label>
                        <input type="password" wire:model="staffPassword" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                        @error('staffPassword') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Role *</label>
                            <select wire:model.live="staffRole" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs bg-white">
                                @foreach(\App\Models\ClinicStaff::ROLES as $rKey => $rLabel)
                                    <option value="{{ $rKey }}">{{ $rLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Assigned Branch</label>
                            <select wire:model="staffBranchId" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs bg-white">
                                <option value="">All Branches</option>
                                @foreach($branches as $b)
                                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1">Granted Permissions (Clinical notes & prescriptions remain doctor-only)</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 bg-[#F7F5EF]/60 p-3 rounded-xl">
                            @foreach(\App\Models\ClinicStaff::AVAILABLE_PERMISSIONS as $pKey => $pLabel)
                                <label class="flex items-center gap-1.5 text-[11px] text-[#123F3B]">
                                    <input type="checkbox" wire:model="staffPermissions" value="{{ $pKey }}" class="rounded text-[#16766D]">
                                    {{ $pLabel }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#123F3B] text-white text-xs font-semibold hover:bg-[#16766D] cursor-pointer">
                        {{ $editingStaffId ? 'Update Staff' : 'Create Staff Account' }}
                    </button>
                </form>

                <div class="lg:col-span-7 bg-white rounded-3xl border border-[#123F3B]/10 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-[#123F3B]/10">
                        <h3 class="text-base font-bold text-[#123F3B]">Clinic Staff Accounts</h3>
                    </div>
                    <div class="divide-y divide-[#123F3B]/10 text-xs">
                        @forelse($staffMembers as $sm)
                            <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <div class="font-bold text-[#123F3B]">{{ $sm->user->name }} &bull; <span class="text-[#16766D]">{{ \App\Models\ClinicStaff::ROLES[$sm->staff_role] ?? $sm->staff_role }}</span></div>
                                    <div class="text-[#263632]/75">{{ $sm->user->email }} &bull; {{ $sm->branch?->name ?? 'All Branches' }}</div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-1 rounded-full font-semibold {{ $sm->is_active ? 'bg-[#16766D]/15 text-[#16766D]' : 'bg-red-100 text-red-700' }}">
                                        {{ $sm->is_active ? 'Active' : 'Suspended' }}
                                    </span>
                                    <button type="button" wire:click="editStaff({{ $sm->id }})" class="px-2.5 py-1 rounded-lg bg-[#F7F5EF] text-[#123F3B] font-semibold cursor-pointer">Edit</button>
                                    <button type="button" wire:click="toggleStaffStatus({{ $sm->id }})" class="px-2.5 py-1 rounded-lg {{ $sm->is_active ? 'bg-red-600 text-white' : 'bg-[#16766D] text-white' }} font-semibold cursor-pointer">
                                        {{ $sm->is_active ? 'Suspend' : 'Activate' }}
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-[#263632]/65">No staff accounts created yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @elseif($activeTab === 'settings')
        <form wire:submit="saveClinicSettings" class="bg-white rounded-3xl p-6 sm:p-8 border border-[#123F3B]/10 shadow-sm max-w-3xl space-y-4">
            <h2 class="text-lg font-bold text-[#123F3B]">Clinic Settings</h2>
            <p class="text-xs text-[#263632]/70">Configure default appointment duration, breaks, daily appointment limits, contact details, and patient booking instructions.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-[#123F3B] mb-1">Default Appointment Duration (minutes)</label>
                    <select wire:model="clinicSlotDuration" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs bg-white">
                        @foreach([15, 20, 30, 45, 60] as $mins)
                            <option value="{{ $mins }}">{{ $mins }} minutes</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#123F3B] mb-1">Daily Appointment Limit (Optional)</label>
                    <input type="number" min="1" max="200" wire:model="clinicMaxDaily" placeholder="e.g. 25" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#123F3B] mb-1">Break Start Time</label>
                    <input type="time" wire:model="clinicBreakStart" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#123F3B] mb-1">Break End Time</label>
                    <input type="time" wire:model="clinicBreakEnd" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#123F3B] mb-1">Clinic Contact Number *</label>
                    <input type="text" wire:model="phone" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#123F3B] mb-1">WhatsApp Number</label>
                    <input type="text" wire:model="whatsapp" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-[#123F3B] mb-1">Primary Clinic Address *</label>
                    <input type="text" wire:model="clinic_address" class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-[#123F3B] mb-1">Patient Booking Instructions</label>
                    <textarea rows="3" wire:model="clinicBookingInstructions" placeholder="e.g. Please arrive 10 minutes before your slot." class="w-full px-3 py-2 rounded-xl border border-[#123F3B]/20 text-xs"></textarea>
                </div>
            </div>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#16766D] text-white text-xs font-semibold hover:bg-[#123F3B] cursor-pointer">
                Save Clinic Settings
            </button>
        </form>
    @endif
</div>
