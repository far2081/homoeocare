<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-6">
        <x-portal-nav
            :showDashboard="false"
            :backUrl="\App\Support\PortalNavigation::safeBackUrl(auth()->user(), null, route('doctors.index'))"
            :breadcrumbs="[
                ['label' => 'Home', 'url' => route('home')],
                ['label' => 'Find a Doctor', 'url' => route('doctors.index')],
                ['label' => $doctor->full_name],
            ]"
        />
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-[#123F3B]/10 overflow-hidden">
        {{-- Top Banner --}}
        <div class="bg-[#123F3B] px-6 sm:px-10 py-8 text-white">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                <div class="flex items-center gap-5">
                    <div class="w-20 h-20 rounded-2xl bg-white/15 border border-[#C5A66A]/40 text-[#C5A66A] font-bold text-2xl flex items-center justify-center shrink-0">
                        {{ $doctor->initials }}
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                            @if($doctor->is_demo)
                                <span class="text-[11px] font-semibold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-[#C5A66A] text-[#123F3B]">Sample Data</span>
                            @endif
                            @if($doctor->isNchVerified())
                                <span class="inline-flex items-center gap-1 text-[11px] font-semibold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-[#16766D] text-white">
                                    NCH Verified {{ $doctor->is_demo ? '(Demo)' : '' }}
                                </span>
                            @elseif($doctor->nch_verification_status === 'pending_review')
                                <span class="text-[11px] font-semibold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-amber-400/20 text-amber-200 border border-amber-300/30">
                                    NCH Verification Pending
                                </span>
                            @else
                                <span class="text-[11px] font-semibold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-white/10 text-white/85 border border-white/20">
                                    NCH Not Independently Verified
                                </span>
                            @endif
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-bold">{{ $doctor->full_name }}</h1>
                        <p class="text-sm text-[#C5A66A] font-medium mt-1">{{ $doctor->qualification }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3">
                    @if($doctor->whatsapp)
                        <a href="https://wa.me/{{ $doctor->whatsapp }}?text={{ urlencode('Assalam-o-Alaikum, I found your profile on HOMEOCARE Pakistan and would like to inquire about a consultation.') }}" target="_blank" rel="noopener noreferrer" class="px-5 py-3 rounded-xl bg-white/10 border border-white/25 text-white text-sm font-semibold hover:bg-white/20 transition-colors">
                            WhatsApp Clinic
                        </a>
                    @endif
                    <button type="button" wire:click="openAppointmentModal" class="px-5 py-3 rounded-xl bg-[#C5A66A] text-[#123F3B] text-sm font-semibold hover:bg-[#d3b67c] transition-colors cursor-pointer">
                        Request Appointment
                    </button>
                </div>
            </div>
        </div>

        {{-- Profile Body --}}
        <div class="p-6 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-7 space-y-8">
                @if($doctor->bio)
                    <div>
                        <h2 class="text-sm font-semibold uppercase tracking-wider text-[#16766D] mb-2">About the Practitioner</h2>
                        <p class="text-sm text-[#263632]/85 leading-relaxed">{{ $doctor->bio }}</p>
                    </div>
                @endif

                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-wider text-[#16766D] mb-3">Areas of Practice & Specialties</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach($doctor->specialties_list as $spec)
                            <span class="px-3.5 py-1.5 rounded-xl bg-[#F7F5EF] border border-[#123F3B]/10 text-sm font-medium text-[#123F3B]">{{ $spec }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="bg-[#F7F5EF]/70 rounded-2xl p-5 border border-[#123F3B]/10">
                    <h2 class="text-sm font-semibold uppercase tracking-wider text-[#16766D] mb-3">Credential & NCH Transparency</h2>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <dt class="text-xs text-[#263632]/65">NCH Registration Number</dt>
                            <dd class="font-semibold text-[#123F3B] mt-0.5">{{ $doctor->nch_registration_number }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-[#263632]/65">NCH Verification Status</dt>
                            <dd class="font-semibold mt-0.5 {{ $doctor->isNchVerified() ? 'text-[#16766D]' : 'text-amber-700' }}">
                                @if($doctor->isNchVerified())
                                    Verified {{ $doctor->is_demo ? '(Demo Sample)' : '' }}
                                @elseif($doctor->nch_verification_status === 'pending_review')
                                    Pending Admin Verification
                                @else
                                    Not Independently Verified
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="lg:col-span-5 space-y-5">
                <div class="bg-[#F7F5EF]/70 rounded-2xl p-6 border border-[#123F3B]/10 space-y-4">
                    <h2 class="text-base font-bold text-[#123F3B]">Clinic & Consultation Details</h2>

                    <div class="space-y-3 text-sm">
                        <div>
                            <span class="text-xs text-[#263632]/65 block">Clinic Name</span>
                            <span class="font-semibold text-[#123F3B]">{{ $doctor->clinic_name }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-[#263632]/65 block">City & Address</span>
                            <span class="text-[#263632]">{{ $doctor->clinic_address }}, {{ $doctor->city }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-[#263632]/65 block">Consultation Availability</span>
                            <span class="font-medium text-[#16766D]">{{ $doctor->consultation_availability }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-[#263632]/65 block">Phone</span>
                            <a href="tel:{{ $doctor->phone }}" class="font-semibold text-[#123F3B] hover:text-[#16766D]">{{ $doctor->phone }}</a>
                        </div>
                        @if($doctor->consultation_fee)
                            <div>
                                <span class="text-xs text-[#263632]/65 block">Consultation Fee</span>
                                <span class="font-bold text-[#123F3B]">PKR {{ number_format($doctor->consultation_fee) }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="pt-3 border-t border-[#123F3B]/10 flex flex-col gap-2.5">
                        <button type="button" wire:click="openAppointmentModal" class="w-full py-3 rounded-xl bg-[#123F3B] text-white text-sm font-semibold hover:bg-[#16766D] transition-colors cursor-pointer">
                            Request Appointment
                        </button>
                        <a href="tel:{{ $doctor->phone }}" class="w-full text-center py-2.5 rounded-xl border border-[#123F3B]/20 text-[#123F3B] text-sm font-semibold hover:bg-white transition-colors">
                            Call Clinic
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Patient Reviews & Ratings --}}
    <section class="mt-8 bg-white rounded-3xl shadow-sm border border-[#123F3B]/10 p-6 sm:p-10 space-y-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-[#123F3B]/10 pb-6">
            <div>
                <h2 class="text-xl font-bold text-[#123F3B]">Verified Patient Reviews & Ratings</h2>
                <p class="text-xs text-[#263632]/70 mt-1">Only patients with completed appointments can submit a review. All reviews undergo moderation.</p>
            </div>

            <div class="flex items-center gap-4 bg-[#F7F5EF] px-5 py-3 rounded-2xl border border-[#123F3B]/10">
                <div class="text-3xl font-bold text-[#123F3B]">{{ number_format($averageRating, 1) }}</div>
                <div>
                    <div class="flex items-center gap-0.5 text-[#C5A66A]">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-4 h-4 {{ $i <= round($averageRating) ? 'fill-current' : 'text-stone-300 fill-current' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <p class="text-xs text-[#263632]/75 mt-0.5">{{ $totalReviews }} {{ Str::plural('review', $totalReviews) }}</p>
                </div>
            </div>
        </div>

        @if($reportFlash)
            <div class="p-3.5 rounded-xl bg-[#16766D]/10 border border-[#16766D]/30 text-xs font-medium text-[#123F3B]">
                {{ $reportFlash }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Star Distribution --}}
            <div class="lg:col-span-4 space-y-2.5">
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

            {{-- Approved Reviews List --}}
            <div class="lg:col-span-8 space-y-4">
                @forelse($approvedReviews as $review)
                    <article class="p-5 rounded-2xl bg-[#F7F5EF]/60 border border-[#123F3B]/10 space-y-2">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-sm text-[#123F3B]">{{ $review->public_author_name }}</span>
                                @if($review->is_verified_patient)
                                    <span class="text-[10px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded-full bg-[#16766D]/15 text-[#16766D]">Verified Patient</span>
                                @endif
                            </div>
                            <span class="text-xs text-[#263632]/65">{{ $review->created_at->format('M d, Y') }}</span>
                        </div>

                        <div class="flex items-center gap-1 text-[#C5A66A]">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-3.5 h-3.5 {{ $i <= $review->rating ? 'fill-current' : 'text-stone-300 fill-current' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>

                        @if($review->title)
                            <h3 class="text-sm font-bold text-[#123F3B]">{{ $review->title }}</h3>
                        @endif

                        <p class="text-sm text-[#263632]/85 leading-relaxed">{{ $review->comment }}</p>

                        @auth
                            <div class="pt-1 flex justify-end">
                                <button type="button" wire:click="openReportModal({{ $review->id }})" class="text-[11px] font-medium text-[#263632]/60 hover:text-red-600 cursor-pointer">
                                    Report Review
                                </button>
                            </div>
                        @endauth
                    </article>
                @empty
                    <p class="text-sm text-[#263632]/70">No approved patient reviews yet.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Report Review Modal --}}
    @if($reportingReviewId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-[#123F3B]/15 relative">
                <button type="button" wire:click="closeReportModal" class="absolute top-4 right-4 p-2 rounded-lg text-[#263632]/60 hover:bg-[#F7F5EF] cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <h3 class="text-lg font-bold text-[#123F3B]">Report Review</h3>
                <p class="text-xs text-[#263632]/70 mt-1">Reports are reviewed by HOMEOCARE administrators.</p>

                @if($reportError)
                    <div class="mt-3 p-3 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 font-medium">{{ $reportError }}</div>
                @endif

                <form wire:submit="submitReport" class="mt-4 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1">Reason for Report *</label>
                        <textarea wire:model="reportReason" rows="3" placeholder="Explain why this review is inappropriate or suspicious..." class="w-full rounded-xl border border-[#123F3B]/20 px-3.5 py-2 text-sm"></textarea>
                        @error('reportReason') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" wire:click="closeReportModal" class="px-4 py-2 rounded-xl border border-[#123F3B]/20 text-xs font-semibold cursor-pointer">Cancel</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-red-600 text-white text-xs font-semibold hover:bg-red-700 cursor-pointer">Submit Report</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Appointment Request Modal --}}
    @if($showAppointmentModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div class="bg-white rounded-2xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-[#123F3B]/15 relative">
                <button type="button" wire:click="$set('showAppointmentModal', false)" class="absolute top-4 right-4 p-2 rounded-lg text-[#263632]/60 hover:bg-[#F7F5EF] cursor-pointer" aria-label="Close">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                @if($appointmentSubmitted)
                    <div class="text-center py-6 space-y-4">
                        <div class="w-14 h-14 mx-auto rounded-full bg-[#16766D]/15 text-[#16766D] flex items-center justify-center">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <h3 class="text-xl font-bold text-[#123F3B]">Appointment Request Sent</h3>
                        <p class="text-sm text-[#263632]/75">
                            Your request for <strong>{{ $doctor->full_name }}</strong> on <strong>{{ $bookedSummary }}</strong> has been recorded with status
                            <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold">Pending Confirmation</span>.
                        </p>
                        <button type="button" wire:click="$set('showAppointmentModal', false)" class="px-6 py-2.5 rounded-xl bg-[#123F3B] text-white text-sm font-semibold cursor-pointer">
                            Done
                        </button>
                    </div>
                @else
                    <h3 class="text-xl font-bold text-[#123F3B]">Request Appointment</h3>
                    <p class="text-xs text-[#263632]/70 mt-1">With {{ $doctor->full_name }} &bull; {{ $doctor->clinic_name }}</p>

                    @if($bookingError)
                        <div class="mt-4 p-3 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 font-medium">
                            {{ $bookingError }}
                        </div>
                    @endif

                    <form wire:submit="submitAppointment" class="mt-5 space-y-4 max-h-[75vh] overflow-y-auto pr-1">
                        @if($doctor->booking_instructions)
                            <div class="p-3 rounded-xl bg-[#F7F5EF] border border-[#123F3B]/10 text-xs text-[#263632]/85">
                                <strong class="text-[#123F3B]">Clinic Instructions:</strong> {{ $doctor->booking_instructions }}
                            </div>
                        @endif

                        @if($activeBranches->isNotEmpty())
                            <div>
                                <label class="block text-xs font-semibold text-[#123F3B] mb-1">Clinic Branch (Optional)</label>
                                <select wire:model.live="selected_branch_id" class="w-full rounded-xl border border-[#123F3B]/20 bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                                    <option value="">Primary Clinic — {{ $doctor->clinic_name }} ({{ $doctor->city }})</option>
                                    @foreach($activeBranches as $branch)
                                        <option value="{{ $branch->id }}">{{ $branch->name }} — {{ $branch->address }}, {{ $branch->city }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">1. Select Date *</label>
                            <input type="date" wire:model.live="preferred_date" min="{{ now(config('app.timezone', 'UTC'))->format('Y-m-d') }}" class="w-full rounded-xl border border-[#123F3B]/20 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                            @error('preferred_date') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1.5">2. Select Available Time Slot ({{ config('app.timezone', 'UTC') }}) *</label>
                            @if(empty($slotData['slots']))
                                <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
                                    {{ $slotData['unavailable_reason'] ?? 'No available slots on this date.' }}
                                </div>
                            @else
                                @if($slotData['unavailable_reason'])
                                    <div class="mb-2 p-2.5 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
                                        {{ $slotData['unavailable_reason'] }}
                                    </div>
                                @endif
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                    @foreach($slotData['slots'] as $slot)
                                        @if($slot['is_available'])
                                            <button type="button" wire:click="selectSlot('{{ $slot['start'] }}')" class="px-2.5 py-2 rounded-xl text-xs font-semibold border transition-colors cursor-pointer {{ $slot_start_time === $slot['start'] ? 'bg-[#123F3B] text-white border-[#123F3B]' : 'bg-[#F7F5EF]/60 text-[#123F3B] border-[#123F3B]/15 hover:border-[#16766D]' }}">
                                                {{ $slot['label'] }}
                                            </button>
                                        @else
                                            <span class="px-2.5 py-2 rounded-xl text-[11px] font-medium border border-stone-200 bg-stone-100 text-stone-400 text-center line-through">
                                                {{ $slot['label'] }}
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                            @error('slot_start_time') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Patient Full Name *</label>
                            <input type="text" wire:model="patient_name" class="w-full rounded-xl border border-[#123F3B]/20 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="e.g. Muhammad Ali">
                            @error('patient_name') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-[#123F3B] mb-1">Phone Number *</label>
                                <input type="text" wire:model="patient_phone" class="w-full rounded-xl border border-[#123F3B]/20 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="0300-1234567">
                                @error('patient_phone') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#123F3B] mb-1">Email (Optional)</label>
                                <input type="email" wire:model="patient_email" class="w-full rounded-xl border border-[#123F3B]/20 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="name@example.com">
                                @error('patient_email') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Reason / Notes (Optional)</label>
                            <textarea wire:model="notes" rows="2" class="w-full rounded-xl border border-[#123F3B]/20 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="Brief description of symptoms or inquiry"></textarea>
                        </div>

                        <button type="submit" @disabled(empty($slotData['available'])) class="w-full py-3 rounded-xl bg-[#16766D] text-white text-sm font-semibold hover:bg-[#123F3B] disabled:opacity-50 transition-colors cursor-pointer">
                            Confirm Appointment Request
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @endif
</div>
