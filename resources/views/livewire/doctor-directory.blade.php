<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <span class="text-xs font-semibold uppercase tracking-widest text-[#16766D]">Pakistan Directory</span>
            <h1 class="mt-1 text-3xl font-bold text-[#123F3B]">Find a Homeopathic Doctor or Clinic</h1>
            <p class="mt-2 text-sm text-[#263632]/75">Search approved HOMEOCARE practitioners by name, clinic, area, city, or specialty.</p>
        </div>
        <a href="{{ route('doctors.register') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#123F3B] text-white text-sm font-semibold hover:bg-[#16766D] transition-colors shrink-0">
            + Join as a Doctor
        </a>
    </div>

    {{-- Search & Filters --}}
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-[#123F3B]/10 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <div class="md:col-span-5">
                <label for="doc-search" class="block text-xs font-semibold uppercase tracking-wider text-[#123F3B]/70 mb-1.5">Doctor, Clinic, or Area</label>
                <input id="doc-search" type="text" wire:model.live.debounce.300ms="search" placeholder="Search by name, clinic, area (e.g. Clifton, Gulberg)..." class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/50 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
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

        <div class="mt-4 pt-4 border-t border-[#123F3B]/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#123F3B]/70 mr-1">Listing Type:</span>
                @foreach(['all' => 'All Listings', 'registered' => 'HOMEOCARE Registered', 'external' => 'External Clinics (Unverified)'] as $ltKey => $ltLabel)
                    <button type="button" wire:click="$set('listingType', '{{ $ltKey }}')" class="px-3 py-1.5 rounded-xl text-xs font-semibold cursor-pointer {{ $listingType === $ltKey ? 'bg-[#123F3B] text-white' : 'bg-[#F7F5EF] text-[#123F3B] hover:bg-[#123F3B]/10' }}">
                        {{ $ltLabel }}
                    </button>
                @endforeach
            </div>
            <div class="flex items-center gap-2">
                <button type="button" wire:click="$set('viewMode', 'list')" class="px-3 py-1.5 rounded-xl text-xs font-semibold cursor-pointer {{ $viewMode === 'list' ? 'bg-[#16766D] text-white' : 'bg-[#F7F5EF] text-[#123F3B]' }}">
                    List & Map
                </button>
                <button type="button" wire:click="$set('viewMode', 'map')" class="px-3 py-1.5 rounded-xl text-xs font-semibold cursor-pointer {{ $viewMode === 'map' ? 'bg-[#16766D] text-white' : 'bg-[#F7F5EF] text-[#123F3B]' }}">
                    Map Focus
                </button>
            </div>
        </div>

        <div wire:loading class="mt-3 text-xs font-medium text-[#16766D]">
            Searching HOMEOCARE doctors and clinics...
        </div>
    </div>

    {{-- Section A: HOMEOCARE Registered Doctors --}}
    @if($listingType !== 'external')
    <section class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-xl font-bold text-[#123F3B]">HOMEOCARE Registered Doctors</h2>
                <p class="text-xs text-[#263632]/70">Approved practitioners accepting online appointment requests on HOMEOCARE Pakistan.</p>
            </div>
            <span class="text-xs font-semibold text-[#16766D]">
                {{ $doctors->count() }} {{ Str::plural('doctor', $doctors->count()) }} found
            </span>
        </div>

        @if($doctors->isEmpty() && empty($externalClinics) && !$externalError)
            <div class="bg-white rounded-2xl p-12 text-center border border-[#123F3B]/10 shadow-sm">
                <div class="w-14 h-14 mx-auto rounded-full bg-[#F7F5EF] text-[#16766D] flex items-center justify-center mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-[#123F3B]">No approved HOMEOCARE doctors are currently available in this area.</h3>
                <p class="mt-1.5 text-sm text-[#263632]/70 max-w-md mx-auto">Try clearing your city or specialty filter, or check back as new verified practitioners join the network.</p>
                <button type="button" wire:click="resetFilters" class="mt-5 px-5 py-2.5 rounded-xl bg-[#123F3B] text-white text-sm font-semibold hover:bg-[#16766D] transition-colors cursor-pointer">
                    Reset All Filters
                </button>
            </div>
        @elseif($doctors->isEmpty())
            <div class="bg-white rounded-2xl p-6 border border-[#123F3B]/10 text-sm text-[#263632]/75 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <span>No approved HOMEOCARE doctors are currently available in this area. See publicly mapped external clinic listings below or reset filters.</span>
                <button type="button" wire:click="resetFilters" class="px-4 py-2 rounded-xl border border-[#123F3B]/20 text-xs font-semibold text-[#123F3B] hover:bg-[#F7F5EF] shrink-0 cursor-pointer">
                    Reset Filters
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
                                        <h3 class="text-base font-bold text-[#123F3B] leading-snug">{{ $doctor->full_name }}</h3>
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

                                @if($doctor->approved_reviews_count > 0)
                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-[#C5A66A]/20 text-[#123F3B]">
                                        {{ number_format((float) $doctor->approved_reviews_avg_rating, 1) }} ★ ({{ $doctor->approved_reviews_count }})
                                    </span>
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
    </section>
    @endif

    {{-- Section B: External Homeopathic Clinics (Zero-Cost OpenStreetMap / Overpass) --}}
    @if($listingType !== 'registered' && $externalConfigured && ($externalError || !empty($externalClinics) || $search !== '' || $city !== '' || $doctors->isEmpty() || $listingType === 'external'))
        <section class="mt-14 pt-10 border-t border-[#123F3B]/10 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-xl font-bold text-[#123F3B]">External Homeopathic Clinics</h2>
                    <p class="text-xs text-[#263632]/70">
                        Publicly mapped clinics from <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer" class="underline text-[#16766D]">OpenStreetMap</a> (&copy; OpenStreetMap contributors). These clinics are not registered or verified by HOMEOCARE.
                    </p>
                </div>
                @if(!empty($externalClinics))
                    <span class="text-xs font-semibold text-[#263632]/70">
                        {{ count($externalClinics) }} external {{ Str::plural('clinic', count($externalClinics)) }}
                    </span>
                @endif
            </div>

            @if($externalError)
                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 font-medium">
                    {{ $externalError }}
                </div>
            @elseif(empty($externalClinics))
                <div class="p-6 rounded-2xl bg-white border border-[#123F3B]/10 text-xs text-[#263632]/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <span>No publicly mapped external homeopathic clinics were found on OpenStreetMap for this search. Are you a practitioner in this area?</span>
                    <a href="{{ route('doctors.register') }}" class="px-4 py-2 rounded-xl bg-[#16766D] text-white font-semibold hover:bg-[#123F3B] shrink-0 text-center">
                        Join HOMEOCARE Pakistan
                    </a>
                </div>
            @else
                {{-- Leaflet Map for External Clinics --}}
                @php
                    $mappable = collect($externalClinics)->filter(fn ($c) => !empty($c['lat']) && !empty($c['lon']))->values();
                @endphp
                @if($mappable->isNotEmpty())
                    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
                    <div wire:ignore class="rounded-2xl overflow-hidden border border-[#123F3B]/10 shadow-sm bg-white">
                        <div id="osm-clinics-map" class="w-full {{ $viewMode === 'map' ? 'h-96 sm:h-[460px]' : 'h-64 sm:h-72' }} z-10"></div>
                    </div>
                    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            const el = document.getElementById('osm-clinics-map');
                            if (!el || typeof L === 'undefined') return;
                            const clinics = @json($mappable);
                            if (!clinics.length) return;
                            const map = L.map(el).setView([clinics[0].lat, clinics[0].lon], 12);
                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                maxZoom: 19,
                                attribution: '&copy; OpenStreetMap contributors'
                            }).addTo(map);
                            const bounds = [];
                            clinics.forEach((c) => {
                                L.marker([c.lat, c.lon]).addTo(map).bindPopup('<strong>' + c.name + '</strong><br>' + (c.address || ''));
                                bounds.push([c.lat, c.lon]);
                            });
                            if (bounds.length > 1) map.fitBounds(bounds, { padding: [30, 30] });
                        });
                    </script>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($externalClinics as $ext)
                        <article class="bg-white rounded-2xl p-6 shadow-sm border border-[#123F3B]/10 flex flex-col justify-between">
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-stone-100 text-stone-700">
                                        {{ $ext['badge'] }}
                                    </span>
                                    <span class="text-[10px] font-medium text-[#263632]/60">
                                        Source: {{ $ext['source'] }}
                                    </span>
                                </div>

                                <h3 class="text-base font-bold text-[#123F3B]">{{ $ext['name'] }}</h3>
                                <p class="mt-1 text-[11px] font-medium text-amber-800 bg-amber-50 border border-amber-200/70 rounded-lg px-2.5 py-1">
                                    {{ $ext['disclaimer'] ?? 'Publicly mapped information. Not registered with or verified by HOMEOCARE.' }}
                                </p>
                                @if(!empty($ext['address']))
                                    <p class="mt-2 text-xs text-[#263632]/80 leading-relaxed">{{ $ext['address'] }}</p>
                                @endif

                                @if(!empty($ext['phone']))
                                    <p class="mt-2 text-xs font-semibold text-[#123F3B]">Phone: {{ $ext['phone'] }}</p>
                                @endif
                            </div>

                            <div class="mt-5 pt-4 border-t border-[#123F3B]/10 space-y-2.5">
                                <div class="flex flex-wrap gap-2">
                                    @if(!empty($ext['phone']))
                                        <a href="tel:{{ $ext['phone'] }}" class="px-3 py-1.5 rounded-xl bg-[#123F3B] text-white text-xs font-semibold hover:bg-[#16766D] transition-colors">
                                            Call
                                        </a>
                                    @endif
                                    @if(!empty($ext['map_url']))
                                        <a href="{{ $ext['map_url'] }}" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-xl border border-[#123F3B]/20 text-[#123F3B] text-xs font-semibold hover:bg-[#F7F5EF]">
                                            View Map
                                        </a>
                                    @endif
                                    @if(!empty($ext['website']))
                                        <a href="{{ $ext['website'] }}" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-xl border border-[#123F3B]/20 text-[#123F3B] text-xs font-semibold hover:bg-[#F7F5EF]">
                                            Website
                                        </a>
                                    @endif
                                </div>
                                <div>
                                    <a href="{{ route('doctors.register') }}" class="text-[11px] font-semibold text-[#16766D] hover:underline">
                                        Claim this clinic / Join HOMEOCARE &rarr;
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    @endif
</div>
