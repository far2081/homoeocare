<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <span class="text-xs font-semibold uppercase tracking-widest text-[#16766D]">Pakistan Directory</span>
            <h1 class="mt-1 text-3xl font-bold text-[#123F3B]">Find a Homeopathic Doctor</h1>
            <p class="mt-2 text-sm text-[#263632]/75">Search approved homeopathic practitioners by name, city, or area of practice. Sample records are marked clearly.</p>
        </div>
        <a href="{{ route('doctors.register') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#123F3B] text-white text-sm font-semibold hover:bg-[#16766D] transition-colors shrink-0">
            + Join as a Doctor
        </a>
    </div>

    {{-- Search & Filters --}}
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-[#123F3B]/10 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <div class="md:col-span-5">
                <label for="doc-search" class="block text-xs font-semibold uppercase tracking-wider text-[#123F3B]/70 mb-1.5">Doctor Name or Clinic</label>
                <input id="doc-search" type="text" wire:model.live.debounce.300ms="search" placeholder="Search by name, qualification, or clinic..." class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/50 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
            </div>

            <div class="md:col-span-3">
                <label for="doc-city" class="block text-xs font-semibold uppercase tracking-wider text-[#123F3B]/70 mb-1.5">City</label>
                <select id="doc-city" wire:model.live="city" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/50 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                    <option value="">All Cities</option>
                    @foreach($cities as $c)
                        <option value="{{ $c }}">{{ $c }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3">
                <label for="doc-specialty" class="block text-xs font-semibold uppercase tracking-wider text-[#123F3B]/70 mb-1.5">Specialty</label>
                <select id="doc-specialty" wire:model.live="specialty" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/50 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                    <option value="">All Specialties</option>
                    @foreach($specialties as $s)
                        <option value="{{ $s }}">{{ $s }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-1 flex items-end">
                <button type="button" wire:click="resetFilters" class="w-full py-2.5 px-3 rounded-xl border border-[#123F3B]/20 text-xs font-semibold text-[#123F3B] hover:bg-[#F7F5EF] transition-colors cursor-pointer">
                    Reset
                </button>
            </div>
        </div>

        <div wire:loading class="mt-3 text-xs font-medium text-[#16766D]">
            Updating results...
        </div>
    </div>

    {{-- Results Count --}}
    <div class="flex items-center justify-between mb-5 text-sm text-[#263632]/75">
        <p>Showing <span class="font-semibold text-[#123F3B]">{{ $doctors->count() }}</span> approved {{ Str::plural('doctor', $doctors->count()) }}</p>
    </div>

    {{-- Doctor Cards --}}
    @if($doctors->isEmpty())
        <div class="bg-white rounded-2xl p-12 text-center border border-[#123F3B]/10 shadow-sm">
            <div class="w-14 h-14 mx-auto rounded-full bg-[#F7F5EF] text-[#16766D] flex items-center justify-center mb-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
            </div>
            <h3 class="text-lg font-bold text-[#123F3B]">No doctors match your filters</h3>
            <p class="mt-1.5 text-sm text-[#263632]/70 max-w-md mx-auto">Try clearing your city or specialty filter, or search for a different practitioner name.</p>
            <button type="button" wire:click="resetFilters" class="mt-5 px-5 py-2.5 rounded-xl bg-[#123F3B] text-white text-sm font-semibold hover:bg-[#16766D] transition-colors cursor-pointer">
                Reset All Filters
            </button>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($doctors as $doctor)
                <article class="bg-white rounded-2xl p-6 shadow-sm border border-[#123F3B]/10 flex flex-col justify-between hover:shadow-md transition-shadow">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3.5">
                                <div class="w-14 h-14 rounded-2xl bg-[#123F3B] text-[#C5A66A] font-bold text-base flex items-center justify-center shrink-0">
                                    {{ $doctor->initials }}
                                </div>
                                <div>
                                    <h2 class="text-base font-bold text-[#123F3B] leading-snug">{{ $doctor->full_name }}</h2>
                                    <p class="text-xs font-medium text-[#16766D] mt-0.5">{{ $doctor->qualification }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-1.5">
                            @if($doctor->isNchVerified())
                                <span class="inline-flex items-center gap-1 text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-[#16766D]/15 text-[#16766D]">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    NCH Verified {{ $doctor->is_demo ? '(Demo)' : '' }}
                                </span>
                            @elseif($doctor->nch_verification_status === 'pending_review')
                                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800">NCH Verification Pending</span>
                            @else
                                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-stone-100 text-stone-700">NCH Not Independently Verified</span>
                            @endif

                            @if($doctor->is_demo)
                                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-[#C5A66A]/20 text-[#123F3B]">Sample Data</span>
                            @endif
                        </div>

                        <div class="mt-4 space-y-1.5 text-xs text-[#263632]/80">
                            <p class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-[#C5A66A] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span><strong class="text-[#123F3B]">{{ $doctor->city }}</strong> &mdash; {{ $doctor->clinic_name }}</span>
                            </p>
                            <p class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-[#C5A66A] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>{{ $doctor->consultation_availability }} &bull; {{ $doctor->experience_years }} yrs exp.</span>
                            </p>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-1.5">
                            @foreach(array_slice($doctor->specialties_list, 0, 3) as $spec)
                                <span class="text-[11px] px-2.5 py-1 rounded-lg bg-[#F7F5EF] text-[#263632]">{{ $spec }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-[#123F3B]/10 flex items-center justify-between gap-3">
                        <span class="text-xs font-medium text-[#263632]/70">
                            @if($doctor->consultation_fee)
                                Fee: <strong class="text-[#123F3B]">PKR {{ number_format($doctor->consultation_fee) }}</strong>
                            @else
                                Fee on Inquiry
                            @endif
                        </span>
                        <a href="{{ route('doctors.show', $doctor->slug) }}" class="px-4 py-2 rounded-xl bg-[#123F3B] text-white text-xs font-semibold hover:bg-[#16766D] transition-colors">
                            View Profile
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
