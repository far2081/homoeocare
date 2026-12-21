<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
    @php
        $adminTabLabels = [
            'doctors' => 'Doctors',
            'appointments' => 'Appointments',
            'reviews' => 'Reviews',
            'subscriptions' => 'Subscriptions & Revenue',
            'settings' => 'Platform Settings',
            'messages' => 'Messages & Complaints',
        ];
        $adminCrumbs = [
            ['label' => 'Dashboard', 'wireClick' => "\$set('activeTab', 'doctors')"],
        ];
        if ($activeTab !== 'doctors' || $selectedDoctor || $selectedAppointment) {
            $adminCrumbs[] = ['label' => $adminTabLabels[$activeTab] ?? ucfirst($activeTab), 'wireClick' => "\$set('activeTab', '{$activeTab}')"];
        }
        if ($selectedDoctor) {
            $adminCrumbs[] = ['label' => 'Doctor Details'];
        } elseif ($selectedAppointment) {
            $adminCrumbs[] = ['label' => 'Appointment Details'];
        }
    @endphp
    <x-portal-nav
        :breadcrumbs="$adminCrumbs"
        :showBack="$activeTab !== 'doctors' || $selectedDoctor !== null || $selectedAppointment !== null"
        :backWireClick="$selectedDoctor ? 'closeDoctorModal' : ($selectedAppointment ? 'closeAppointmentModal' : '\$set(\'activeTab\', \'doctors\')')"
        dashboardWireClick="$set('activeTab', 'doctors')"
    />

    {{-- Top Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-semibold uppercase tracking-widest text-[#16766D]">Administration</span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#123F3B]">HOMEOCARE Admin Dashboard</h1>
            <p class="text-xs text-[#263632]/70 mt-1">Manage doctor applications, listing approvals, and independent NCH verification status.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('doctors.index') }}" class="px-4 py-2 rounded-xl border border-[#123F3B]/20 text-xs font-semibold text-[#123F3B] hover:bg-white">
                View Public Directory
            </a>
            <button type="button" wire:click="logout" class="px-4 py-2 rounded-xl bg-[#123F3B] text-white text-xs font-semibold hover:bg-[#16766D] cursor-pointer">
                Sign Out
            </button>
        </div>
    </div>

    {{-- Flash Message --}}
    @if($flashMessage)
        <div class="bg-[#16766D]/10 border border-[#16766D]/30 text-[#123F3B] px-4 py-3 rounded-xl text-sm font-medium flex items-center justify-between">
            <span>{{ $flashMessage }}</span>
            <button type="button" wire:click="$set('flashMessage', '')" class="text-xs font-semibold underline cursor-pointer">Dismiss</button>
        </div>
    @endif

    {{-- Stats Grid --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-[#123F3B]/10 shadow-sm">
            <span class="text-xs text-[#263632]/65">Total Doctors</span>
            <p class="text-2xl font-bold text-[#123F3B] mt-1">{{ $stats['total_doctors'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-amber-200 shadow-sm">
            <span class="text-xs text-amber-800">Pending Applications</span>
            <p class="text-2xl font-bold text-amber-700 mt-1">{{ $stats['pending_applications'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-[#16766D]/25 shadow-sm">
            <span class="text-xs text-[#16766D]">Approved Doctors</span>
            <p class="text-2xl font-bold text-[#16766D] mt-1">{{ $stats['approved_doctors'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-red-200 shadow-sm">
            <span class="text-xs text-red-700">Rejected</span>
            <p class="text-2xl font-bold text-red-700 mt-1">{{ $stats['rejected_applications'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-[#123F3B]/10 shadow-sm">
            <span class="text-xs text-[#263632]/65">Clinics</span>
            <p class="text-2xl font-bold text-[#123F3B] mt-1">{{ $stats['clinics'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-[#123F3B]/10 shadow-sm">
            <span class="text-xs text-[#263632]/65">Medical Stores</span>
            <p class="text-2xl font-bold text-[#123F3B] mt-1">{{ $stats['stores'] }}</p>
        </div>
    </div>

    {{-- Operational Overview --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="bg-[#F7F5EF] rounded-2xl p-4 border border-[#123F3B]/10">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#16766D]">Incomplete Onboarding</span>
            <p class="text-xl font-bold text-[#123F3B] mt-1">{{ $operationalStats['incomplete_onboarding'] }} <span class="text-xs font-normal text-[#263632]/70">approved</span></p>
        </div>
        <div class="bg-[#F7F5EF] rounded-2xl p-4 border border-[#16766D]/25">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#16766D]">Completed Onboarding</span>
            <p class="text-xl font-bold text-[#16766D] mt-1">{{ $operationalStats['completed_onboarding'] }} <span class="text-xs font-normal text-[#263632]/70">approved</span></p>
        </div>
        <div class="bg-[#F7F5EF] rounded-2xl p-4 border border-[#123F3B]/10">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-amber-800">Awaiting NCH Review</span>
            <p class="text-xl font-bold text-amber-700 mt-1">{{ $operationalStats['awaiting_nch'] }}</p>
        </div>
        <div class="bg-[#F7F5EF] rounded-2xl p-4 border border-[#123F3B]/10">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#16766D]">Upcoming Appointments</span>
            <p class="text-xl font-bold text-[#123F3B] mt-1">{{ $operationalStats['upcoming_appointments'] }}</p>
        </div>
        <div class="bg-[#F7F5EF] rounded-2xl p-4 border border-[#123F3B]/10">
            <span class="text-[11px] font-semibold uppercase tracking-wider text-red-700">Expiring Within 7 Days</span>
            <p class="text-xl font-bold text-red-700 mt-1">{{ $operationalStats['expiring_soon'] }}</p>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="flex flex-wrap gap-2 border-b border-[#123F3B]/10 pb-3">
        <button type="button" wire:click="$set('activeTab', 'doctors')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'doctors' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
            Doctor Applications ({{ $stats['total_doctors'] }})
        </button>
        <button type="button" wire:click="$set('activeTab', 'appointments')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'appointments' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
            Appointment Requests ({{ $appointments->count() }})
        </button>
        <button type="button" wire:click="$set('activeTab', 'reviews')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'reviews' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
            Reviews Moderation ({{ $pendingReviewsCount }} pending)
        </button>
        <button type="button" wire:click="$set('activeTab', 'subscriptions')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'subscriptions' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
            Subscriptions & Revenue ({{ $revenueStats['pending_payments'] }} pending)
        </button>
        <button type="button" wire:click="$set('activeTab', 'messages')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'messages' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
            Contact Messages ({{ $messages->count() }})
        </button>
        <button type="button" wire:click="$set('activeTab', 'settings')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'settings' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
            Platform Settings
        </button>
    </div>

    @if($activeTab === 'doctors')
        {{-- Policy Notice --}}
        <div class="bg-[#C5A66A]/15 border border-[#C5A66A]/40 rounded-2xl px-5 py-3.5 text-xs text-[#123F3B]">
            <strong>Verification Policy:</strong> Approving a doctor's application publishes their directory listing, but <strong>never</strong> automatically marks their NCH registration as verified. Update NCH verification separately after credential review.
        </div>

        {{-- Search & Status Filter --}}
        <div class="bg-white rounded-2xl p-4 border border-[#123F3B]/10 shadow-sm flex flex-col md:flex-row gap-4 justify-between">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search doctors by name, email, city, NCH number..." class="w-full md:w-96 rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/50 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">

            <div class="flex flex-wrap gap-2">
                @foreach([
                    'all' => 'All Doctors',
                    'pending' => 'Pending Apps',
                    'approved' => 'Approved',
                    'rejected' => 'Rejected',
                    'nch_pending' => 'NCH Pending',
                    'nch_verified' => 'NCH Verified',
                    'nch_unverified' => 'NCH Unverified',
                ] as $key => $label)
                    <button type="button" wire:click="$set('statusFilter', '{{ $key }}')" class="px-3 py-2 rounded-xl text-xs font-semibold cursor-pointer {{ $statusFilter === $key ? 'bg-[#16766D] text-white' : 'bg-[#F7F5EF] text-[#123F3B] hover:bg-[#123F3B]/10' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Doctors Table --}}
        <div class="bg-white rounded-2xl border border-[#123F3B]/10 shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#123F3B]/10 bg-[#F7F5EF]/70 text-[11px] font-semibold uppercase tracking-wider text-[#123F3B]/75">
                        <th class="py-3.5 px-4">Doctor</th>
                        <th class="py-3.5 px-4">City & Clinic</th>
                        <th class="py-3.5 px-4">NCH No.</th>
                        <th class="py-3.5 px-4">Listing Status</th>
                        <th class="py-3.5 px-4">NCH Verification (Separate)</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#123F3B]/10 text-sm">
                    @forelse($doctors as $doc)
                        <tr class="hover:bg-[#F7F5EF]/40">
                            <td class="py-4 px-4">
                                <div class="font-semibold text-[#123F3B]">{{ $doc->full_name }}</div>
                                <div class="text-xs text-[#263632]/70">{{ $doc->qualification }} &bull; {{ $doc->email }}</div>
                                @if($doc->is_demo)
                                    <span class="inline-block mt-1 text-[10px] font-semibold px-2 py-0.5 rounded bg-[#C5A66A]/20 text-[#123F3B]">Sample Data</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-xs">
                                <div class="font-semibold text-[#123F3B]">{{ $doc->city }}</div>
                                <div class="text-[#263632]/75">{{ $doc->clinic_name }}</div>
                            </td>
                            <td class="py-4 px-4 text-xs font-mono text-[#123F3B]">{{ $doc->nch_registration_number }}</td>
                            <td class="py-4 px-4">
                                @if($doc->application_status === 'approved')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-[#16766D]/15 text-[#16766D]">Approved</span>
                                @elseif($activeTab === 'reviews')
        <div class="bg-white rounded-2xl p-4 border border-[#123F3B]/10 shadow-sm flex flex-col md:flex-row gap-4 justify-between">
            <input type="text" wire:model.live.debounce.300ms="reviewSearch" placeholder="Search by doctor, patient, or review content..." class="w-full md:w-96 rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/50 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">

            <div class="flex flex-wrap gap-2">
                @foreach(['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'hidden' => 'Hidden', 'removed' => 'Removed', 'reported' => 'Reported'] as $key => $label)
                    <button type="button" wire:click="$set('reviewFilter', '{{ $key }}')" class="px-3.5 py-2 rounded-xl text-xs font-semibold cursor-pointer {{ $reviewFilter === $key ? 'bg-[#16766D] text-white' : 'bg-[#F7F5EF] text-[#123F3B] hover:bg-[#123F3B]/10' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#123F3B]/10 shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#123F3B]/10 bg-[#F7F5EF]/70 text-[11px] font-semibold uppercase tracking-wider text-[#123F3B]/75">
                        <th class="py-3.5 px-4">Doctor & Patient</th>
                        <th class="py-3.5 px-4">Rating & Feedback</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Moderation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#123F3B]/10 text-sm">
                    @forelse($reviews as $rev)
                        <tr class="hover:bg-[#F7F5EF]/40">
                            <td class="py-3.5 px-4 text-xs">
                                <div class="font-semibold text-[#123F3B]">{{ $rev->doctor?->full_name ?? 'N/A' }}</div>
                                <div class="text-[#263632]/70">By: {{ $rev->patient?->name ?? 'Patient' }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-xs max-w-md">
                                <div class="font-bold text-[#C5A66A]">{{ $rev->rating }} ★ @if($rev->title)<span class="text-[#123F3B] ml-1">{{ $rev->title }}</span>@endif</div>
                                <div class="text-[#263632]/80 mt-0.5 line-clamp-2">{{ $rev->comment }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $rev->status === 'approved' ? 'bg-[#16766D]/15 text-[#16766D]' : ($rev->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-700') }}">
                                    {{ ucfirst($rev->status) }}
                                </span>
                                @if($rev->open_reports_count > 0)
                                    <span class="block mt-1 text-[10px] font-semibold text-red-600">{{ $rev->open_reports_count }} open {{ Str::plural('report', $rev->open_reports_count) }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="inline-flex gap-1.5">
                                    <button type="button" wire:click="viewReview({{ $rev->id }})" class="px-3 py-1.5 rounded-lg border border-[#123F3B]/20 text-xs font-semibold text-[#123F3B] hover:bg-[#F7F5EF] cursor-pointer">
                                        Moderate
                                    </button>
                                    @if($rev->status !== 'approved')
                                        <button type="button" wire:click="moderateReview({{ $rev->id }}, 'approved')" class="px-3 py-1.5 rounded-lg bg-[#16766D] text-white text-xs font-semibold hover:bg-[#123F3B] cursor-pointer">
                                            Approve
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-sm text-[#263632]/70">No reviews match your filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @elseif($doc->application_status === 'pending')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Pending</span>
                                @elseif($activeTab === 'reviews')
        <div class="bg-white rounded-2xl p-4 border border-[#123F3B]/10 shadow-sm flex flex-col md:flex-row gap-4 justify-between">
            <input type="text" wire:model.live.debounce.300ms="reviewSearch" placeholder="Search by doctor, patient, or review content..." class="w-full md:w-96 rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/50 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">

            <div class="flex flex-wrap gap-2">
                @foreach(['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'hidden' => 'Hidden', 'removed' => 'Removed', 'reported' => 'Reported'] as $key => $label)
                    <button type="button" wire:click="$set('reviewFilter', '{{ $key }}')" class="px-3.5 py-2 rounded-xl text-xs font-semibold cursor-pointer {{ $reviewFilter === $key ? 'bg-[#16766D] text-white' : 'bg-[#F7F5EF] text-[#123F3B] hover:bg-[#123F3B]/10' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#123F3B]/10 shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#123F3B]/10 bg-[#F7F5EF]/70 text-[11px] font-semibold uppercase tracking-wider text-[#123F3B]/75">
                        <th class="py-3.5 px-4">Doctor & Patient</th>
                        <th class="py-3.5 px-4">Rating & Feedback</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Moderation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#123F3B]/10 text-sm">
                    @forelse($reviews as $rev)
                        <tr class="hover:bg-[#F7F5EF]/40">
                            <td class="py-3.5 px-4 text-xs">
                                <div class="font-semibold text-[#123F3B]">{{ $rev->doctor?->full_name ?? 'N/A' }}</div>
                                <div class="text-[#263632]/70">By: {{ $rev->patient?->name ?? 'Patient' }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-xs max-w-md">
                                <div class="font-bold text-[#C5A66A]">{{ $rev->rating }} ★ @if($rev->title)<span class="text-[#123F3B] ml-1">{{ $rev->title }}</span>@endif</div>
                                <div class="text-[#263632]/80 mt-0.5 line-clamp-2">{{ $rev->comment }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $rev->status === 'approved' ? 'bg-[#16766D]/15 text-[#16766D]' : ($rev->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-700') }}">
                                    {{ ucfirst($rev->status) }}
                                </span>
                                @if($rev->open_reports_count > 0)
                                    <span class="block mt-1 text-[10px] font-semibold text-red-600">{{ $rev->open_reports_count }} open {{ Str::plural('report', $rev->open_reports_count) }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="inline-flex gap-1.5">
                                    <button type="button" wire:click="viewReview({{ $rev->id }})" class="px-3 py-1.5 rounded-lg border border-[#123F3B]/20 text-xs font-semibold text-[#123F3B] hover:bg-[#F7F5EF] cursor-pointer">
                                        Moderate
                                    </button>
                                    @if($rev->status !== 'approved')
                                        <button type="button" wire:click="moderateReview({{ $rev->id }}, 'approved')" class="px-3 py-1.5 rounded-lg bg-[#16766D] text-white text-xs font-semibold hover:bg-[#123F3B] cursor-pointer">
                                            Approve
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-sm text-[#263632]/70">No reviews match your filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Rejected</span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <select wire:change="updateNchVerification({{ $doc->id }}, $event.target.value)" class="rounded-lg border border-[#123F3B]/20 bg-white px-2.5 py-1.5 text-xs font-medium text-[#123F3B] focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                                    <option value="unverified" @selected($doc->nch_verification_status === 'unverified')>Unverified</option>
                                    <option value="pending_review" @selected($doc->nch_verification_status === 'pending_review')>Pending Review</option>
                                    <option value="more_info_required" @selected($doc->nch_verification_status === 'more_info_required')>More Info Required</option>
                                    <option value="rejected" @selected($doc->nch_verification_status === 'rejected')>Rejected</option>
                                    <option value="verified" @selected($doc->nch_verification_status === 'verified')>Verified (Demo)</option>
                                </select>
                                @if($doc->verification_documents_count > 0)
                                    <span class="block text-[10px] text-[#16766D] font-semibold mt-1">{{ $doc->verification_documents_count }} {{ Str::plural('doc', $doc->verification_documents_count) }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right">
                                <div class="inline-flex flex-wrap justify-end gap-1.5">
                                    <button type="button" wire:click="viewDoctor({{ $doc->id }})" class="px-2.5 py-1.5 rounded-lg border border-[#123F3B]/20 text-xs font-semibold text-[#123F3B] hover:bg-[#F7F5EF] cursor-pointer">
                                        View
                                    </button>
                                    @if($doc->application_status !== 'approved')
                                        <button type="button" wire:click="approveDoctor({{ $doc->id }})" class="px-2.5 py-1.5 rounded-lg bg-[#16766D] text-white text-xs font-semibold hover:bg-[#123F3B] cursor-pointer">
                                            Approve
                                        </button>
                                    @endif
                                    @if($doc->application_status !== 'rejected')
                                        <button type="button" wire:click="rejectDoctor({{ $doc->id }})" class="px-2.5 py-1.5 rounded-lg bg-red-600 text-white text-xs font-semibold hover:bg-red-700 cursor-pointer">
                                            Reject
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-sm text-[#263632]/70">No doctor applications match your filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $doctors->links() }}
        </div>
    @elseif($activeTab === 'reviews')
        <div class="bg-white rounded-2xl p-4 border border-[#123F3B]/10 shadow-sm flex flex-col md:flex-row gap-4 justify-between">
            <input type="text" wire:model.live.debounce.300ms="reviewSearch" placeholder="Search by doctor, patient, or review content..." class="w-full md:w-96 rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/50 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">

            <div class="flex flex-wrap gap-2">
                @foreach(['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'hidden' => 'Hidden', 'removed' => 'Removed', 'reported' => 'Reported'] as $key => $label)
                    <button type="button" wire:click="$set('reviewFilter', '{{ $key }}')" class="px-3.5 py-2 rounded-xl text-xs font-semibold cursor-pointer {{ $reviewFilter === $key ? 'bg-[#16766D] text-white' : 'bg-[#F7F5EF] text-[#123F3B] hover:bg-[#123F3B]/10' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#123F3B]/10 shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#123F3B]/10 bg-[#F7F5EF]/70 text-[11px] font-semibold uppercase tracking-wider text-[#123F3B]/75">
                        <th class="py-3.5 px-4">Doctor & Patient</th>
                        <th class="py-3.5 px-4">Rating & Feedback</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Moderation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#123F3B]/10 text-sm">
                    @forelse($reviews as $rev)
                        <tr class="hover:bg-[#F7F5EF]/40">
                            <td class="py-3.5 px-4 text-xs">
                                <div class="font-semibold text-[#123F3B]">{{ $rev->doctor?->full_name ?? 'N/A' }}</div>
                                <div class="text-[#263632]/70">By: {{ $rev->patient?->name ?? 'Patient' }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-xs max-w-md">
                                <div class="font-bold text-[#C5A66A]">{{ $rev->rating }} ★ @if($rev->title)<span class="text-[#123F3B] ml-1">{{ $rev->title }}</span>@endif</div>
                                <div class="text-[#263632]/80 mt-0.5 line-clamp-2">{{ $rev->comment }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $rev->status === 'approved' ? 'bg-[#16766D]/15 text-[#16766D]' : ($rev->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-700') }}">
                                    {{ ucfirst($rev->status) }}
                                </span>
                                @if($rev->open_reports_count > 0)
                                    <span class="block mt-1 text-[10px] font-semibold text-red-600">{{ $rev->open_reports_count }} open {{ Str::plural('report', $rev->open_reports_count) }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="inline-flex gap-1.5">
                                    <button type="button" wire:click="viewReview({{ $rev->id }})" class="px-3 py-1.5 rounded-lg border border-[#123F3B]/20 text-xs font-semibold text-[#123F3B] hover:bg-[#F7F5EF] cursor-pointer">
                                        Moderate
                                    </button>
                                    @if($rev->status !== 'approved')
                                        <button type="button" wire:click="moderateReview({{ $rev->id }}, 'approved')" class="px-3 py-1.5 rounded-lg bg-[#16766D] text-white text-xs font-semibold hover:bg-[#123F3B] cursor-pointer">
                                            Approve
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-sm text-[#263632]/70">No reviews match your filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @elseif($activeTab === 'appointments')
        <div class="bg-white rounded-2xl p-4 border border-[#123F3B]/10 shadow-sm flex flex-col md:flex-row gap-4 justify-between">
            <input type="text" wire:model.live.debounce.300ms="appointmentSearch" placeholder="Search by patient, doctor, clinic, or YYYY-MM-DD..." class="w-full md:w-96 rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/50 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">

            <div class="flex flex-wrap gap-2">
                @foreach(['all' => 'All', 'requested' => 'Requested', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled', 'completed' => 'Completed'] as $key => $label)
                    <button type="button" wire:click="$set('appointmentStatusFilter', '{{ $key }}')" class="px-3.5 py-2 rounded-xl text-xs font-semibold cursor-pointer {{ $appointmentStatusFilter === $key ? 'bg-[#16766D] text-white' : 'bg-[#F7F5EF] text-[#123F3B] hover:bg-[#123F3B]/10' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#123F3B]/10 shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#123F3B]/10 bg-[#F7F5EF]/70 text-[11px] font-semibold uppercase tracking-wider text-[#123F3B]/75">
                        <th class="py-3.5 px-4">Patient</th>
                        <th class="py-3.5 px-4">Doctor & Clinic</th>
                        <th class="py-3.5 px-4">Date & Slot</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#123F3B]/10 text-sm">
                    @forelse($appointments as $appt)
                        @php
                            $rowKey = $appt->doctor_id . '|' . $appt->preferred_date->toDateString() . '|' . $appt->slot_start_time;
                            $hasConflict = $appt->slot_start_time && in_array($rowKey, $conflictKeys, true);
                        @endphp
                        <tr class="hover:bg-[#F7F5EF]/40">
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-[#123F3B]">{{ $appt->patient_name }}</div>
                                <div class="text-xs text-[#263632]/70">{{ $appt->patient_phone }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-xs">
                                <div class="font-semibold text-[#16766D]">{{ $appt->doctor?->full_name ?? 'N/A' }}</div>
                                <div class="text-[#263632]/70">{{ $appt->doctor?->clinic_name }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-xs">
                                <div>{{ $appt->preferred_date->format('M d, Y') }} &bull; {{ $appt->preferred_time }}</div>
                                @if($hasConflict)
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded bg-red-100 text-red-700 text-[10px] font-semibold">Conflict Detected</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $appt->status === 'confirmed' ? 'bg-[#16766D]/15 text-[#16766D]' : ($appt->status === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800') }}">
                                    {{ ucfirst($appt->status) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <button type="button" wire:click="viewAppointment({{ $appt->id }})" class="px-3 py-1.5 rounded-lg border border-[#123F3B]/20 text-xs font-semibold text-[#123F3B] hover:bg-[#F7F5EF] cursor-pointer">
                                    View
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-sm text-[#263632]/70">No appointments match your filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @elseif($activeTab === 'subscriptions')
        <div class="space-y-8">
            {{-- A. HOMEOCARE Platform Revenue (Subscriptions Only) --}}
            <div class="bg-white rounded-2xl p-5 border border-[#16766D]/25 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <span class="text-[11px] font-semibold uppercase tracking-widest text-[#16766D]">A. HOMEOCARE Platform Revenue</span>
                    <h2 class="text-base font-bold text-[#123F3B]">Doctor Subscription Payments & Renewals</h2>
                    <p class="text-xs text-[#263632]/70">Strictly tracks HOMEOCARE subscription revenue only (separate from doctor clinic earnings).</p>
                </div>
                <div class="flex flex-wrap items-end gap-2">
                    <div>
                        <label class="block text-[11px] font-semibold text-[#123F3B] mb-1">From</label>
                        <input type="date" wire:model.live="revFromDate" class="px-3 py-1.5 rounded-xl border border-[#123F3B]/20 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-[#123F3B] mb-1">To</label>
                        <input type="date" wire:model.live="revToDate" class="px-3 py-1.5 rounded-xl border border-[#123F3B]/20 text-xs">
                    </div>
                    @if($revFromDate || $revToDate)
                        <button type="button" wire:click="$set('revFromDate', ''); $set('revToDate', '')" class="px-3 py-1.5 rounded-xl bg-[#F7F5EF] text-xs font-semibold text-[#123F3B] cursor-pointer">Clear</button>
                    @endif
                </div>
            </div>

            {{-- Revenue KPIs --}}
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
                <div class="bg-white rounded-2xl p-4 border border-[#16766D]/25 shadow-sm">
                    <span class="text-[11px] text-[#16766D]">Verified Revenue</span>
                    <p class="text-lg font-bold text-[#123F3B] mt-1">PKR {{ number_format($revenueStats['total_revenue_pkr']) }}</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-[#123F3B]/10 shadow-sm">
                    <span class="text-[11px] text-[#263632]/65">Active Subscribers</span>
                    <p class="text-xl font-bold text-[#16766D] mt-1">{{ $revenueStats['active_subscribers'] }}</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-[#C5A66A]/40 shadow-sm">
                    <span class="text-[11px] text-[#123F3B]">Trial Users</span>
                    <p class="text-xl font-bold text-[#123F3B] mt-1">{{ $revenueStats['trial_users'] }}</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-stone-200 shadow-sm">
                    <span class="text-[11px] text-stone-600">Expired</span>
                    <p class="text-xl font-bold text-stone-700 mt-1">{{ $revenueStats['expired_subscriptions'] }}</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-amber-200 shadow-sm">
                    <span class="text-[11px] text-amber-800">Pending Payments</span>
                    <p class="text-xl font-bold text-amber-700 mt-1">{{ $revenueStats['pending_payments'] }}</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-[#16766D]/25 shadow-sm">
                    <span class="text-[11px] text-[#16766D]">Approved</span>
                    <p class="text-xl font-bold text-[#16766D] mt-1">{{ $revenueStats['approved_payments'] }}</p>
                </div>
                <div class="bg-white rounded-2xl p-4 border border-red-200 shadow-sm">
                    <span class="text-[11px] text-red-700">Rejected</span>
                    <p class="text-xl font-bold text-red-700 mt-1">{{ $revenueStats['rejected_payments'] }}</p>
                </div>
            </div>

            {{-- Monthly Revenue Breakdown --}}
            @if($monthlyRevenue->isNotEmpty())
                <div class="bg-white rounded-2xl p-5 border border-[#123F3B]/10 shadow-sm">
                    <h3 class="text-sm font-bold text-[#123F3B] mb-3">Verified Revenue by Month</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-3">
                        @foreach($monthlyRevenue as $mr)
                            <div class="p-3 rounded-xl bg-[#F7F5EF] border border-[#123F3B]/10 text-xs">
                                <div class="font-semibold text-[#123F3B]">{{ $mr['month'] }}</div>
                                <div class="font-bold text-[#16766D] mt-0.5">PKR {{ number_format($mr['total']) }}</div>
                                <div class="text-[#263632]/65">{{ $mr['count'] }} {{ Str::plural('payment', $mr['count']) }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- B. Doctor Clinic Revenue (Aggregate Only — Separate from Platform Revenue) --}}
            <div class="bg-white rounded-2xl p-5 border border-[#123F3B]/10 shadow-sm space-y-4">
                <div>
                    <span class="text-[11px] font-semibold uppercase tracking-widest text-[#C5A66A]">B. Doctor Clinic Revenue (Aggregate Only)</span>
                    <h3 class="text-sm font-bold text-[#123F3B]">Platform-Wide Clinic Financial Activity</h3>
                    <p class="text-xs text-[#263632]/70">Aggregate clinic billing totals across the network. Not counted as HOMEOCARE platform revenue; private patient details are never exposed.</p>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                    <div class="p-3.5 rounded-xl bg-[#F7F5EF]/70 border border-[#123F3B]/10">
                        <span class="text-[11px] text-[#263632]/65 block">Clinic Fees Billed</span>
                        <p class="text-sm font-bold text-[#123F3B] mt-1">PKR {{ number_format($doctorClinicAggregateStats['total_clinic_fees_billed'], 0) }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-[#F7F5EF]/70 border border-[#123F3B]/10">
                        <span class="text-[11px] text-[#263632]/65 block">Clinic Collections</span>
                        <p class="text-sm font-bold text-[#16766D] mt-1">PKR {{ number_format($doctorClinicAggregateStats['total_clinic_collections'], 0) }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-[#F7F5EF]/70 border border-[#123F3B]/10">
                        <span class="text-[11px] text-[#263F32]/65 block">Clinic Outstanding</span>
                        <p class="text-sm font-bold text-amber-700 mt-1">PKR {{ number_format($doctorClinicAggregateStats['total_clinic_outstanding'], 0) }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-[#F7F5EF]/70 border border-[#123F3B]/10">
                        <span class="text-[11px] text-[#263632]/65 block">Clinic Expenses</span>
                        <p class="text-sm font-bold text-red-700 mt-1">PKR {{ number_format($doctorClinicAggregateStats['total_clinic_expenses'], 0) }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-[#F7F5EF]/70 border border-[#123F3B]/10">
                        <span class="text-[11px] text-[#263632]/65 block">Clinics Using Finance</span>
                        <p class="text-sm font-bold text-[#123F3B] mt-1">{{ $doctorClinicAggregateStats['active_clinics_recording'] }}</p>
                    </div>
                </div>
            </div>

            {{-- Payment Verification Queue --}}
            <div class="bg-white rounded-2xl border border-[#123F3B]/10 shadow-sm overflow-x-auto">
                <div class="px-5 py-4 border-b border-[#123F3B]/10">
                    <h3 class="text-sm font-bold text-[#123F3B]">Manual Payment Verification & Transactions</h3>
                </div>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#123F3B]/10 bg-[#F7F5EF]/70 text-[11px] font-semibold uppercase tracking-wider text-[#123F3B]/75">
                            <th class="py-3 px-4">Doctor</th>
                            <th class="py-3 px-4">Plan & Method</th>
                            <th class="py-3 px-4">Amount</th>
                            <th class="py-3 px-4">Reference</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#123F3B]/10 text-xs">
                        @forelse($subscriptionPayments as $pay)
                            <tr>
                                <td class="py-3 px-4 font-semibold text-[#123F3B]">{{ $pay->doctor?->full_name ?? 'N/A' }}</td>
                                <td class="py-3 px-4">{{ $pay->plan?->name }} &bull; {{ $pay->payment_method }}</td>
                                <td class="py-3 px-4 font-bold text-[#123F3B]">PKR {{ number_format($pay->amount_pkr) }}</td>
                                <td class="py-3 px-4 font-mono">{{ $pay->transaction_reference }}</td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-0.5 rounded-full font-semibold {{ $pay->status === 'approved' ? 'bg-[#16766D]/15 text-[#16766D]' : ($pay->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800') }}">
                                        {{ ucfirst($pay->status) }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <div class="inline-flex gap-1.5">
                                        <a href="{{ route('payment.proofs.download', $pay) }}" class="px-2.5 py-1 rounded-lg bg-[#F7F5EF] text-[#123F3B] font-semibold">Proof</a>
                                        <button type="button" wire:click="viewPayment({{ $pay->id }})" class="px-2.5 py-1 rounded-lg border border-[#123F3B]/20 text-[#123F3B] font-semibold cursor-pointer">Review</button>
                                        @if($pay->status === 'pending')
                                            <button type="button" wire:click="approvePayment({{ $pay->id }})" class="px-2.5 py-1 rounded-lg bg-[#16766D] text-white font-semibold cursor-pointer">Approve</button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-8 text-center text-[#263632]/65">No payment requests yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Plan Management & Feature Gating --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7 bg-white rounded-3xl p-6 border border-[#123F3B]/10 shadow-sm space-y-5">
                    <h3 class="text-base font-bold text-[#123F3B]">{{ $editingPlanId ? 'Edit Subscription Plan' : 'Create Subscription Plan' }}</h3>
                    <form wire:submit="saveSubscriptionPlan" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Plan Name *</label>
                            <input type="text" wire:model="planName" placeholder="e.g. Professional Monthly" class="w-full rounded-xl border border-[#123F3B]/20 px-3.5 py-2 text-sm">
                            @error('planName') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Price (PKR) *</label>
                            <input type="number" wire:model="planPricePkr" min="0" class="w-full rounded-xl border border-[#123F3B]/20 px-3.5 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Duration (Days) *</label>
                            <input type="number" wire:model="planDurationDays" min="1" class="w-full rounded-xl border border-[#123F3B]/20 px-3.5 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Trial Days</label>
                            <input type="number" wire:model="planTrialDays" min="0" class="w-full rounded-xl border border-[#123F3B]/20 px-3.5 py-2 text-sm">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="inline-flex items-center gap-2 text-xs font-semibold text-[#123F3B]">
                                <input type="checkbox" wire:model="planTrialEligible" class="rounded text-[#16766D]">
                                Eligible for Free Trial
                            </label>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Included Features (comma-separated)</label>
                            <input type="text" wire:model="planFeaturesText" placeholder="Custom Scheduling, Priority Listing, Reviews" class="w-full rounded-xl border border-[#123F3B]/20 px-3.5 py-2 text-sm">
                        </div>
                        <div class="sm:col-span-2 flex justify-end gap-2">
                            @if($editingPlanId)
                                <button type="button" wire:click="cancelEditPlan" class="px-4 py-2 rounded-xl border border-[#123F3B]/20 text-xs font-semibold cursor-pointer">Cancel</button>
                            @endif
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#123F3B] text-white text-xs font-semibold hover:bg-[#16766D] cursor-pointer">
                                {{ $editingPlanId ? 'Update Plan' : 'Create Plan' }}
                            </button>
                        </div>
                    </form>

                    <div class="pt-4 border-t border-[#123F3B]/10 space-y-2">
                        @foreach($subscriptionPlans as $sp)
                            <div class="flex flex-wrap items-center justify-between gap-2 py-2 border-b border-[#123F3B]/10 last:border-0 text-xs">
                                <div>
                                    <span class="font-bold text-[#123F3B]">{{ $sp->name }}</span>
                                    <span class="ml-2 text-[#16766D] font-semibold">PKR {{ number_format($sp->price_pkr) }} / {{ $sp->duration_days }}d</span>
                                    <span class="ml-2 text-[#263632]/65">({{ $sp->subscriptions_count }} subs &bull; {{ ucfirst($sp->status) }})</span>
                                </div>
                                <div class="flex gap-1.5">
                                    <button type="button" wire:click="editPlan({{ $sp->id }})" class="px-2.5 py-1 rounded-lg bg-[#F7F5EF] font-semibold cursor-pointer">Edit</button>
                                    @if($sp->status !== 'active')
                                        <button type="button" wire:click="setPlanStatus({{ $sp->id }}, 'active')" class="px-2.5 py-1 rounded-lg bg-[#16766D] text-white font-semibold cursor-pointer">Activate</button>
                                    @else
                                        <button type="button" wire:click="setPlanStatus({{ $sp->id }}, 'inactive')" class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800 font-semibold cursor-pointer">Deactivate</button>
                                    @endif
                                    @if($sp->status !== 'archived')
                                        <button type="button" wire:click="setPlanStatus({{ $sp->id }}, 'archived')" class="px-2.5 py-1 rounded-lg bg-stone-100 text-stone-700 font-semibold cursor-pointer">Archive</button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Payment Methods & Gated Features --}}
                <div class="lg:col-span-5 space-y-6">
                    <div class="bg-white rounded-3xl p-6 border border-[#123F3B]/10 shadow-sm space-y-4">
                        <h3 class="text-base font-bold text-[#123F3B]">Feature Access Restrictions</h3>
                        <p class="text-xs text-[#263632]/70">Select features that require an active subscription or trial.</p>
                        <div class="space-y-2">
                            @foreach(\App\Models\SubscriptionPlan::FEATURE_LABELS as $fKey => $fLabel)
                                <label class="flex items-center gap-2 text-xs font-medium text-[#123F3B]">
                                    <input type="checkbox" wire:model="gatedFeatures" value="{{ $fKey }}" class="rounded text-[#16766D]">
                                    {{ $fLabel }}
                                </label>
                            @endforeach
                        </div>
                        <button type="button" wire:click="saveGatedFeatures" class="px-4 py-2 rounded-xl bg-[#123F3B] text-white text-xs font-semibold cursor-pointer">Save Restrictions</button>
                    </div>

                    <div class="bg-white rounded-3xl p-6 border border-[#123F3B]/10 shadow-sm space-y-4">
                        <h3 class="text-base font-bold text-[#123F3B]">Payment Methods (Pakistan)</h3>
                        <form wire:submit="savePaymentMethod" class="space-y-2.5">
                            <input type="text" wire:model="pmName" placeholder="Method Name (e.g. Easypaisa)" class="w-full rounded-xl border border-[#123F3B]/20 px-3 py-2 text-xs">
                            <input type="text" wire:model="pmAccountTitle" placeholder="Account Title" class="w-full rounded-xl border border-[#123F3B]/20 px-3 py-2 text-xs">
                            <input type="text" wire:model="pmAccountNumber" placeholder="Account / IBAN / Mobile No." class="w-full rounded-xl border border-[#123F3B]/20 px-3 py-2 text-xs">
                            <input type="text" wire:model="pmInstructions" placeholder="Instructions" class="w-full rounded-xl border border-[#123F3B]/20 px-3 py-2 text-xs">
                            <button type="submit" class="w-full py-2 rounded-xl bg-[#16766D] text-white text-xs font-semibold cursor-pointer">Save Payment Method</button>
                        </form>
                        <div class="space-y-1.5 pt-2 border-t border-[#123F3B]/10 text-xs">
                            @foreach($paymentMethodsList as $pm)
                                <div class="flex items-center justify-between py-1">
                                    <span><strong>{{ $pm->name }}</strong> ({{ $pm->account_number ?: 'Configured' }})</span>
                                    <button type="button" wire:click="togglePaymentMethod({{ $pm->id }})" class="text-[11px] font-semibold {{ $pm->is_active ? 'text-[#16766D]' : 'text-stone-500' }} cursor-pointer">
                                        {{ $pm->is_active ? 'Active' : 'Disabled' }}
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @elseif($activeTab === 'reviews')
        <div class="bg-white rounded-2xl p-4 border border-[#123F3B]/10 shadow-sm flex flex-col md:flex-row gap-4 justify-between">
            <input type="text" wire:model.live.debounce.300ms="reviewSearch" placeholder="Search by doctor, patient, or review content..." class="w-full md:w-96 rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/50 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">

            <div class="flex flex-wrap gap-2">
                @foreach(['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'hidden' => 'Hidden', 'removed' => 'Removed', 'reported' => 'Reported'] as $key => $label)
                    <button type="button" wire:click="$set('reviewFilter', '{{ $key }}')" class="px-3.5 py-2 rounded-xl text-xs font-semibold cursor-pointer {{ $reviewFilter === $key ? 'bg-[#16766D] text-white' : 'bg-[#F7F5EF] text-[#123F3B] hover:bg-[#123F3B]/10' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#123F3B]/10 shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#123F3B]/10 bg-[#F7F5EF]/70 text-[11px] font-semibold uppercase tracking-wider text-[#123F3B]/75">
                        <th class="py-3.5 px-4">Doctor & Patient</th>
                        <th class="py-3.5 px-4">Rating & Feedback</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Moderation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#123F3B]/10 text-sm">
                    @forelse($reviews as $rev)
                        <tr class="hover:bg-[#F7F5EF]/40">
                            <td class="py-3.5 px-4 text-xs">
                                <div class="font-semibold text-[#123F3B]">{{ $rev->doctor?->full_name ?? 'N/A' }}</div>
                                <div class="text-[#263632]/70">By: {{ $rev->patient?->name ?? 'Patient' }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-xs max-w-md">
                                <div class="font-bold text-[#C5A66A]">{{ $rev->rating }} ★ @if($rev->title)<span class="text-[#123F3B] ml-1">{{ $rev->title }}</span>@endif</div>
                                <div class="text-[#263632]/80 mt-0.5 line-clamp-2">{{ $rev->comment }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $rev->status === 'approved' ? 'bg-[#16766D]/15 text-[#16766D]' : ($rev->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-700') }}">
                                    {{ ucfirst($rev->status) }}
                                </span>
                                @if($rev->open_reports_count > 0)
                                    <span class="block mt-1 text-[10px] font-semibold text-red-600">{{ $rev->open_reports_count }} open {{ Str::plural('report', $rev->open_reports_count) }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="inline-flex gap-1.5">
                                    <button type="button" wire:click="viewReview({{ $rev->id }})" class="px-3 py-1.5 rounded-lg border border-[#123F3B]/20 text-xs font-semibold text-[#123F3B] hover:bg-[#F7F5EF] cursor-pointer">
                                        Moderate
                                    </button>
                                    @if($rev->status !== 'approved')
                                        <button type="button" wire:click="moderateReview({{ $rev->id }}, 'approved')" class="px-3 py-1.5 rounded-lg bg-[#16766D] text-white text-xs font-semibold hover:bg-[#123F3B] cursor-pointer">
                                            Approve
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-sm text-[#263632]/70">No reviews match your filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @elseif($activeTab === 'settings')
        <form wire:submit="savePlatformSettings" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-[#123F3B]/10 shadow-sm space-y-4">
                    <h2 class="text-lg font-bold text-[#123F3B]">General & Public Contact Settings</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Platform Name *</label>
                            <input type="text" wire:model="platformName" class="w-full rounded-xl border border-[#123F3B]/20 px-3.5 py-2 text-sm">
                            @error('platformName') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Tagline *</label>
                            <input type="text" wire:model="platformTagline" class="w-full rounded-xl border border-[#123F3B]/20 px-3.5 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Contact Email *</label>
                            <input type="email" wire:model="contactEmail" class="w-full rounded-xl border border-[#123F3B]/20 px-3.5 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Contact Phone *</label>
                            <input type="text" wire:model="contactPhone" class="w-full rounded-xl border border-[#123F3B]/20 px-3.5 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">WhatsApp Contact</label>
                            <input type="text" wire:model="whatsappContact" class="w-full rounded-xl border border-[#123F3B]/20 px-3.5 py-2 text-sm">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-[#123F3B] mb-1">Currency</label>
                                <select wire:model="defaultCurrency" class="w-full rounded-xl border border-[#123F3B]/20 px-3 py-2 text-sm">
                                    <option value="PKR">PKR</option>
                                    <option value="USD">USD</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#123F3B] mb-1">Default Slot</label>
                                <select wire:model="defaultAppointmentDuration" class="w-full rounded-xl border border-[#123F3B]/20 px-3 py-2 text-sm">
                                    @foreach([15, 20, 30, 45, 60] as $d)
                                        <option value="{{ $d }}">{{ $d }} min</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Timezone *</label>
                            <input type="text" wire:model="appTimezone" class="w-full rounded-xl border border-[#123F3B]/20 px-3.5 py-2 text-sm">
                            @error('appTimezone') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Appointment Cancellation Policy *</label>
                            <textarea wire:model="cancellationPolicy" rows="2" class="w-full rounded-xl border border-[#123F3B]/20 px-3.5 py-2 text-sm"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Platform Logo (PNG/JPG/WEBP)</label>
                            <input type="file" wire:model="logoUpload" accept=".png,.jpg,.jpeg,.webp" class="w-full text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Favicon (PNG/ICO/JPG)</label>
                            <input type="file" wire:model="faviconUpload" accept=".png,.ico,.jpg,.jpeg" class="w-full text-xs">
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 space-y-6">
                    <div class="bg-white rounded-3xl p-6 border border-[#123F3B]/10 shadow-sm space-y-3">
                        <h3 class="text-base font-bold text-[#123F3B]">Registration & Maintenance</h3>
                        <label class="flex items-center gap-2.5 text-xs font-semibold text-[#123F3B]">
                            <input type="checkbox" wire:model="doctorApplicationsEnabled" class="rounded text-[#16766D]">
                            Allow New Doctor Applications
                        </label>
                        <label class="flex items-center gap-2.5 text-xs font-semibold text-[#123F3B]">
                            <input type="checkbox" wire:model="patientRegistrationEnabled" class="rounded text-[#16766D]">
                            Allow New Patient Registrations
                        </label>
                        <label class="flex items-center gap-2.5 text-xs font-semibold text-red-700 pt-2 border-t border-[#123F3B]/10">
                            <input type="checkbox" wire:model="maintenanceMode" class="rounded text-red-600">
                            Enable Public Maintenance Mode (Admins retain access)
                        </label>
                    </div>

                    <div class="bg-white rounded-3xl p-6 border border-[#123F3B]/10 shadow-sm space-y-2.5">
                        <h3 class="text-base font-bold text-[#123F3B]">Email Notification Preferences</h3>
                        <p class="text-[11px] text-[#263632]/65">SMTP credentials are managed securely via server environment variables.</p>
                        <label class="flex items-center gap-2 text-xs text-[#123F3B]"><input type="checkbox" wire:model="notifyNewDoctorApplication"> New Doctor Applications</label>
                        <label class="flex items-center gap-2 text-xs text-[#123F3B]"><input type="checkbox" wire:model="notifyDoctorStatus"> Doctor Approval / Rejection</label>
                        <label class="flex items-center gap-2 text-xs text-[#123F3B]"><input type="checkbox" wire:model="notifyNewAppointment"> New Appointment Requests</label>
                        <label class="flex items-center gap-2 text-xs text-[#123F3B]"><input type="checkbox" wire:model="notifyAppointmentStatus"> Appointment Confirmation / Cancellation</label>
                        <label class="flex items-center gap-2 text-xs text-[#123F3B]"><input type="checkbox" wire:model="notifyPaymentSubmitted"> Payment Submission</label>
                        <label class="flex items-center gap-2 text-xs text-[#123F3B]"><input type="checkbox" wire:model="notifyPaymentStatus"> Payment Approval / Rejection</label>
                        <label class="flex items-center gap-2 text-xs text-[#123F3B]"><input type="checkbox" wire:model="notifySubscriptionExpiry"> Subscription Expiry Reminders</label>
                    </div>

                    <button type="submit" class="w-full py-3 rounded-xl bg-[#123F3B] text-white text-sm font-semibold hover:bg-[#16766D] cursor-pointer">
                        Save Platform Settings
                    </button>
                </div>
            </div>
        </form>
    @else
        <div class="bg-white rounded-2xl border border-[#123F3B]/10 shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#123F3B]/10 bg-[#F7F5EF]/70 text-[11px] font-semibold uppercase tracking-wider text-[#123F3B]/75">
                        <th class="py-3.5 px-4">Sender</th>
                        <th class="py-3.5 px-4">Subject</th>
                        <th class="py-3.5 px-4">Message</th>
                        <th class="py-3.5 px-4">Received</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#123F3B]/10 text-sm">
                    @forelse($messages as $msg)
                        <tr>
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-[#123F3B]">{{ $msg->name }}</div>
                                <div class="text-xs text-[#263632]/70">{{ $msg->email }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-xs font-semibold text-[#16766D]">{{ $msg->subject }}</td>
                            <td class="py-3.5 px-4 text-xs text-[#263632]/80 max-w-md">{{ $msg->message }}</td>
                            <td class="py-3.5 px-4 text-xs text-[#263632]/65">{{ $msg->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-sm text-[#263632]/70">No contact messages yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 bg-white rounded-2xl border border-[#123F3B]/10 shadow-sm overflow-x-auto">
            <div class="px-5 py-4 border-b border-[#123F3B]/10">
                <h3 class="text-sm font-bold text-[#123F3B]">Patient Complaints & Grievances ({{ $patientComplaints->count() }})</h3>
            </div>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#123F3B]/10 bg-[#F7F5EF]/70 text-[11px] font-semibold uppercase tracking-wider text-[#123F3B]/75">
                        <th class="py-3 px-4">Patient & Doctor</th>
                        <th class="py-3 px-4">Subject & Description</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#123F3B]/10 text-xs">
                    @forelse($patientComplaints as $pc)
                        <tr>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-[#123F3B]">{{ $pc->patient?->name ?? 'Patient' }}</div>
                                @if($pc->doctor)
                                    <div class="text-[#263632]/70">Re: {{ $pc->doctor->full_name }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-4 max-w-md">
                                <div class="font-semibold text-[#16766D]">{{ $pc->subject }}</div>
                                <div class="text-[#263632]/80">{{ $pc->description }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-full font-semibold {{ $pc->status === 'resolved' ? 'bg-[#16766D]/15 text-[#16766D]' : 'bg-amber-100 text-amber-800' }}">
                                    {{ str_replace('_', ' ', ucfirst($pc->status)) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                                @if($pc->status !== 'resolved')
                                    <button type="button" wire:click="resolvePatientComplaint({{ $pc->id }}, 'resolved', 'Resolved by HOMEOCARE Administration.')" class="px-2.5 py-1 rounded-lg bg-[#16766D] text-white font-semibold cursor-pointer">Resolve</button>
                                @endif
                                @if($pc->status === 'open')
                                    <button type="button" wire:click="resolvePatientComplaint({{ $pc->id }}, 'under_review', 'Your complaint is under administrative review.')" class="px-2.5 py-1 rounded-lg bg-[#F7F5EF] text-[#123F3B] font-semibold cursor-pointer">Review</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-[#263632]/65">No patient complaints submitted.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    {{-- View Doctor Application Modal --}}
    @if($selectedDoctor)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl border border-[#123F3B]/15 relative max-h-[90vh] overflow-y-auto">
                <button type="button" wire:click="closeModal" class="absolute top-4 right-4 p-2 rounded-lg text-[#263632]/60 hover:bg-[#F7F5EF] cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                <h2 class="text-xl font-bold text-[#123F3B]">{{ $selectedDoctor->full_name }}</h2>
                <p class="text-xs text-[#16766D] font-medium mt-0.5">{{ $selectedDoctor->qualification }}</p>

                <dl class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm bg-[#F7F5EF]/70 p-4 rounded-2xl border border-[#123F3B]/10">
                    <div>
                        <dt class="text-xs text-[#263632]/65">Email</dt>
                        <dd class="font-medium text-[#123F3B]">{{ $selectedDoctor->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#263632]/65">Phone</dt>
                        <dd class="font-medium text-[#123F3B]">{{ $selectedDoctor->phone }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#263632]/65">NCH Registration Number</dt>
                        <dd class="font-mono font-semibold text-[#123F3B]">{{ $selectedDoctor->nch_registration_number }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-[#263632]/65">City</dt>
                        <dd class="font-medium text-[#123F3B]">{{ $selectedDoctor->city }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs text-[#263632]/65">Clinic & Address</dt>
                        <dd class="font-medium text-[#123F3B]">{{ $selectedDoctor->clinic_name }} &mdash; {{ $selectedDoctor->clinic_address }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs text-[#263632]/65">Areas of Practice</dt>
                        <dd class="font-medium text-[#123F3B]">{{ $selectedDoctor->areas_of_practice }}</dd>
                    </div>
                </dl>

                <div class="mt-5">
                    <label class="block text-xs font-semibold text-[#123F3B] mb-1.5">Admin Review Notes (Internal)</label>
                    <textarea wire:model="adminNotes" rows="2" class="w-full rounded-xl border border-[#123F3B]/20 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="Optional notes about verification or application..."></textarea>
                    <div class="mt-2 flex justify-end">
                        <button type="button" wire:click="saveNotes" class="px-4 py-1.5 rounded-lg bg-[#F7F5EF] text-[#123F3B] text-xs font-semibold hover:bg-[#123F3B]/10 cursor-pointer">Save Notes</button>
                    </div>
                </div>

                {{-- NCH Verification Documents & Review --}}
                <div class="mt-5 pt-5 border-t border-[#123F3B]/10 space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-[#123F3B]">NCH Verification Review</h3>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-[#F7F5EF] text-[#123F3B]">
                            {{ str_replace('_', ' ', ucfirst($selectedDoctor->nch_verification_status)) }}
                        </span>
                    </div>

                    @if($selectedDoctor->verificationDocuments->isNotEmpty())
                        <div class="space-y-1.5 bg-[#F7F5EF]/60 p-3 rounded-xl border border-[#123F3B]/10">
                            @foreach($selectedDoctor->verificationDocuments as $doc)
                                <div class="flex items-center justify-between text-xs py-1">
                                    <div>
                                        <span class="font-semibold text-[#123F3B]">{{ $doc->type_label }}</span>
                                        <span class="text-[#263632]/70 ml-1">({{ $doc->original_name }})</span>
                                    </div>
                                    <a href="{{ route('verification.documents.download', $doc) }}" class="px-2.5 py-1 rounded-lg bg-white border border-[#123F3B]/15 font-semibold text-[#123F3B] hover:bg-[#123F3B] hover:text-white">
                                        Download
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @elseif($activeTab === 'reviews')
        <div class="bg-white rounded-2xl p-4 border border-[#123F3B]/10 shadow-sm flex flex-col md:flex-row gap-4 justify-between">
            <input type="text" wire:model.live.debounce.300ms="reviewSearch" placeholder="Search by doctor, patient, or review content..." class="w-full md:w-96 rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/50 px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">

            <div class="flex flex-wrap gap-2">
                @foreach(['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'hidden' => 'Hidden', 'removed' => 'Removed', 'reported' => 'Reported'] as $key => $label)
                    <button type="button" wire:click="$set('reviewFilter', '{{ $key }}')" class="px-3.5 py-2 rounded-xl text-xs font-semibold cursor-pointer {{ $reviewFilter === $key ? 'bg-[#16766D] text-white' : 'bg-[#F7F5EF] text-[#123F3B] hover:bg-[#123F3B]/10' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-[#123F3B]/10 shadow-sm overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-[#123F3B]/10 bg-[#F7F5EF]/70 text-[11px] font-semibold uppercase tracking-wider text-[#123F3B]/75">
                        <th class="py-3.5 px-4">Doctor & Patient</th>
                        <th class="py-3.5 px-4">Rating & Feedback</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Moderation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#123F3B]/10 text-sm">
                    @forelse($reviews as $rev)
                        <tr class="hover:bg-[#F7F5EF]/40">
                            <td class="py-3.5 px-4 text-xs">
                                <div class="font-semibold text-[#123F3B]">{{ $rev->doctor?->full_name ?? 'N/A' }}</div>
                                <div class="text-[#263632]/70">By: {{ $rev->patient?->name ?? 'Patient' }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-xs max-w-md">
                                <div class="font-bold text-[#C5A66A]">{{ $rev->rating }} ★ @if($rev->title)<span class="text-[#123F3B] ml-1">{{ $rev->title }}</span>@endif</div>
                                <div class="text-[#263632]/80 mt-0.5 line-clamp-2">{{ $rev->comment }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $rev->status === 'approved' ? 'bg-[#16766D]/15 text-[#16766D]' : ($rev->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-700') }}">
                                    {{ ucfirst($rev->status) }}
                                </span>
                                @if($rev->open_reports_count > 0)
                                    <span class="block mt-1 text-[10px] font-semibold text-red-600">{{ $rev->open_reports_count }} open {{ Str::plural('report', $rev->open_reports_count) }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="inline-flex gap-1.5">
                                    <button type="button" wire:click="viewReview({{ $rev->id }})" class="px-3 py-1.5 rounded-lg border border-[#123F3B]/20 text-xs font-semibold text-[#123F3B] hover:bg-[#F7F5EF] cursor-pointer">
                                        Moderate
                                    </button>
                                    @if($rev->status !== 'approved')
                                        <button type="button" wire:click="moderateReview({{ $rev->id }}, 'approved')" class="px-3 py-1.5 rounded-lg bg-[#16766D] text-white text-xs font-semibold hover:bg-[#123F3B] cursor-pointer">
                                            Approve
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-sm text-[#263632]/70">No reviews match your filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @else
                        <p class="text-xs text-[#263632]/65">No verification documents uploaded by this doctor yet.</p>
                    @endif

                    <div>
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1">Verification Reason / Feedback (required for Reject or More Info)</label>
                        <textarea wire:model="verificationReason" rows="2" class="w-full rounded-xl border border-[#123F3B]/20 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="Enter reason for rejection or requested clarification..."></textarea>
                        @error('verificationReason') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <button type="button" wire:click="reviewNchVerification({{ $selectedDoctor->id }}, 'verified')" class="px-3.5 py-2 rounded-xl bg-[#16766D] text-white text-xs font-semibold hover:bg-[#123F3B] cursor-pointer">
                            Mark NCH Verified
                        </button>
                        <button type="button" wire:click="reviewNchVerification({{ $selectedDoctor->id }}, 'more_info_required')" class="px-3.5 py-2 rounded-xl bg-amber-600 text-white text-xs font-semibold hover:bg-amber-700 cursor-pointer">
                            Request More Info
                        </button>
                        <button type="button" wire:click="reviewNchVerification({{ $selectedDoctor->id }}, 'rejected')" class="px-3.5 py-2 rounded-xl bg-red-600 text-white text-xs font-semibold hover:bg-red-700 cursor-pointer">
                            Reject Verification
                        </button>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-[#123F3B]/10 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex gap-2">
                        <button type="button" wire:click="approveDoctor({{ $selectedDoctor->id }})" class="px-4 py-2 rounded-xl bg-[#16766D] text-white text-xs font-semibold hover:bg-[#123F3B] cursor-pointer">
                            Approve Listing
                        </button>
                        <button type="button" wire:click="rejectDoctor({{ $selectedDoctor->id }})" class="px-4 py-2 rounded-xl bg-red-600 text-white text-xs font-semibold hover:bg-red-700 cursor-pointer">
                            Reject Application
                        </button>
                    </div>
                    <button type="button" wire:click="toggleFeatured({{ $selectedDoctor->id }})" class="px-4 py-2 rounded-xl border border-[#C5A66A] text-[#123F3B] text-xs font-semibold hover:bg-[#C5A66A]/15 cursor-pointer">
                        {{ $selectedDoctor->is_featured ? 'Remove from Featured' : 'Feature on Homepage' }}
                    </button>
                    @if($selectedDoctor->user)
                        <button type="button" wire:click="toggleDoctorAccountSuspension({{ $selectedDoctor->id }})" class="px-4 py-2 rounded-xl border border-red-300 text-red-700 text-xs font-semibold hover:bg-red-50 cursor-pointer">
                            {{ $selectedDoctor->user->is_suspended ? 'Reactivate Account' : 'Suspend Account' }}
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- View Appointment Details Modal --}}
    @if($selectedAppointment)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-[#123F3B]/15 relative">
                <button type="button" wire:click="closeModal" class="absolute top-4 right-4 p-2 rounded-lg text-[#263632]/60 hover:bg-[#F7F5EF] cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <h2 class="text-xl font-bold text-[#123F3B]">Appointment #{{ $selectedAppointment->id }}</h2>
                <dl class="mt-4 space-y-2.5 text-sm bg-[#F7F5EF]/70 p-4 rounded-2xl border border-[#123F3B]/10">
                    <div><dt class="text-xs text-[#263632]/65">Patient</dt><dd class="font-semibold text-[#123F3B]">{{ $selectedAppointment->patient_name }} ({{ $selectedAppointment->patient_phone }})</dd></div>
                    <div><dt class="text-xs text-[#263632]/65">Doctor & Clinic</dt><dd class="font-medium text-[#16766D]">{{ $selectedAppointment->doctor?->full_name }} &mdash; {{ $selectedAppointment->doctor?->clinic_name }}</dd></div>
                    <div><dt class="text-xs text-[#263632]/65">Date & Slot</dt><dd class="font-medium text-[#123F3B]">{{ $selectedAppointment->preferred_date->format('M d, Y') }} &bull; {{ $selectedAppointment->preferred_time }}</dd></div>
                    <div><dt class="text-xs text-[#263632]/65">Status</dt><dd class="font-semibold">{{ ucfirst($selectedAppointment->status) }}</dd></div>
                    @if($selectedAppointment->notes)
                        <div><dt class="text-xs text-[#263632]/65">Notes</dt><dd>{{ $selectedAppointment->notes }}</dd></div>
                    @endif
                </dl>
            </div>
        </div>
    @endif

    {{-- Moderate Review Modal --}}
    @if($selectedReview)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl border border-[#123F3B]/15 relative max-h-[90vh] overflow-y-auto">
                <button type="button" wire:click="closeModal" class="absolute top-4 right-4 p-2 rounded-lg text-[#263632]/60 hover:bg-[#F7F5EF] cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <h2 class="text-xl font-bold text-[#123F3B]">Moderate Review #{{ $selectedReview->id }}</h2>
                <p class="text-xs text-[#16766D] font-medium mt-0.5">{{ $selectedReview->doctor?->full_name }} &bull; By {{ $selectedReview->patient?->name }}</p>

                <div class="mt-4 p-4 rounded-2xl bg-[#F7F5EF]/70 border border-[#123F3B]/10 space-y-2 text-sm">
                    <div class="font-bold text-[#C5A66A]">{{ $selectedReview->rating }} ★ @if($selectedReview->title)<span class="text-[#123F3B] ml-1">{{ $selectedReview->title }}</span>@endif</div>
                    <p class="text-[#263632]">{{ $selectedReview->comment }}</p>
                    <div class="text-xs text-[#263632]/65">Current Status: <strong>{{ ucfirst($selectedReview->status) }}</strong></div>
                </div>

                @if($selectedReview->reports->isNotEmpty())
                    <div class="mt-4 space-y-2">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-red-700">Reports ({{ $selectedReview->reports->count() }})</h3>
                        @foreach($selectedReview->reports as $rep)
                            <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-xs">
                                <span class="font-semibold text-red-800">{{ $rep->reporter?->name ?? 'User' }} ({{ ucfirst($rep->status) }}):</span>
                                <span class="text-red-700 ml-1">{{ $rep->reason }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="mt-4">
                    <label class="block text-xs font-semibold text-[#123F3B] mb-1">Moderation Reason (required for Hide / Remove)</label>
                    <textarea wire:model="moderationReason" rows="2" class="w-full rounded-xl border border-[#123F3B]/20 px-3.5 py-2 text-sm"></textarea>
                    @error('moderationReason') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="mt-5 flex flex-wrap justify-between gap-2">
                    <div class="flex flex-wrap gap-2">
                        <button type="button" wire:click="moderateReview({{ $selectedReview->id }}, 'approved')" class="px-4 py-2 rounded-xl bg-[#16766D] text-white text-xs font-semibold hover:bg-[#123F3B] cursor-pointer">Approve</button>
                        <button type="button" wire:click="moderateReview({{ $selectedReview->id }}, 'hidden')" class="px-4 py-2 rounded-xl bg-amber-600 text-white text-xs font-semibold hover:bg-amber-700 cursor-pointer">Hide</button>
                        <button type="button" wire:click="moderateReview({{ $selectedReview->id }}, 'removed')" class="px-4 py-2 rounded-xl bg-red-600 text-white text-xs font-semibold hover:bg-red-700 cursor-pointer">Remove</button>
                    </div>
                    @if($selectedReview->reports->where('status', 'open')->isNotEmpty())
                        <button type="button" wire:click="dismissReviewReports({{ $selectedReview->id }})" class="px-3.5 py-2 rounded-xl border border-[#123F3B]/20 text-xs font-semibold cursor-pointer">Dismiss Reports</button>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- Review Payment Modal --}}
    @if($selectedPayment)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-[#123F3B]/15 relative">
                <button type="button" wire:click="closeModal" class="absolute top-4 right-4 p-2 rounded-lg text-[#263632]/60 hover:bg-[#F7F5EF] cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <h2 class="text-xl font-bold text-[#123F3B]">Verify Payment #{{ $selectedPayment->id }}</h2>
                <dl class="mt-4 space-y-2 text-sm bg-[#F7F5EF]/70 p-4 rounded-2xl border border-[#123F3B]/10">
                    <div><dt class="text-xs text-[#263632]/65">Doctor</dt><dd class="font-semibold text-[#123F3B]">{{ $selectedPayment->doctor?->full_name }}</dd></div>
                    <div><dt class="text-xs text-[#263632]/65">Plan & Amount</dt><dd class="font-semibold text-[#16766D]">{{ $selectedPayment->plan?->name }} &mdash; PKR {{ number_format($selectedPayment->amount_pkr) }}</dd></div>
                    <div><dt class="text-xs text-[#263632]/65">Method & Reference</dt><dd class="font-mono text-xs">{{ $selectedPayment->payment_method }} &bull; {{ $selectedPayment->transaction_reference }}</dd></div>
                    <div><dt class="text-xs text-[#263632]/65">Uploaded Proof</dt><dd><a href="{{ route('payment.proofs.download', $selectedPayment) }}" class="text-xs font-semibold text-[#16766D] underline">Download Receipt ({{ $selectedPayment->proof_original_name }})</a></dd></div>
                </dl>

                @if($selectedPayment->status === 'pending')
                    <div class="mt-4">
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1">Rejection Reason (required if rejecting)</label>
                        <textarea wire:model="paymentRejectionReason" rows="2" class="w-full rounded-xl border border-[#123F3B]/20 px-3.5 py-2 text-sm"></textarea>
                        @error('paymentRejectionReason') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div class="mt-5 flex justify-end gap-2">
                        <button type="button" wire:click="rejectPayment({{ $selectedPayment->id }})" class="px-4 py-2 rounded-xl bg-red-600 text-white text-xs font-semibold hover:bg-red-700 cursor-pointer">Reject</button>
                        <button type="button" wire:click="approvePayment({{ $selectedPayment->id }})" class="px-4 py-2 rounded-xl bg-[#16766D] text-white text-xs font-semibold hover:bg-[#123F3B] cursor-pointer">Approve & Activate</button>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
