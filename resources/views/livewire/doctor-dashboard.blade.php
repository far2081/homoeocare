<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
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

    {{-- Tabs --}}
    <div class="flex flex-wrap gap-2 border-b border-[#123F3B]/10 pb-3">
        <button type="button" wire:click="$set('activeTab', 'appointments')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'appointments' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
            Appointment Requests ({{ $appointments->count() }})
        </button>
        <button type="button" wire:click="$set('activeTab', 'profile')" class="px-4 py-2 rounded-xl text-sm font-semibold cursor-pointer {{ $activeTab === 'profile' ? 'bg-[#123F3B] text-white' : 'bg-white text-[#123F3B] border border-[#123F3B]/15' }}">
            Edit Practice Profile
        </button>
    </div>

    @if($activeTab === 'appointments')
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
                                @elseif($appt->status === 'cancelled')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Cancelled</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Requested</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right">
                                <div class="inline-flex gap-1.5">
                                    @if($appt->status !== 'confirmed')
                                        <button type="button" wire:click="updateAppointmentStatus({{ $appt->id }}, 'confirmed')" class="px-3 py-1.5 rounded-lg bg-[#16766D] text-white text-xs font-semibold hover:bg-[#123F3B] cursor-pointer">
                                            Confirm
                                        </button>
                                    @endif
                                    @if($appt->status !== 'cancelled')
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
    @else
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
    @endif
</div>
