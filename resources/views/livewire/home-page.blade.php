<div>
    {{-- Hero Section --}}
    <section class="relative overflow-hidden bg-[#123F3B] text-white">
        <div class="absolute inset-0 opacity-10 pointer-events-none">
            <svg class="w-full h-full" viewBox="0 0 1200 600" fill="none">
                <circle cx="980" cy="120" r="240" stroke="#C5A66A" stroke-width="1.5"/>
                <circle cx="980" cy="120" r="160" stroke="#C5A66A" stroke-width="1"/>
                <circle cx="150" cy="480" r="180" stroke="#16766D" stroke-width="1.5"/>
            </svg>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-[#C5A66A]/30 text-xs font-medium tracking-wide text-[#C5A66A]">
                        <span class="w-2 h-2 rounded-full bg-[#C5A66A]"></span>
                        HOMEOCARE Pakistan &bull; Find. Connect. Care.
                    </div>

                    <h1 class="text-3xl sm:text-5xl font-bold tracking-tight leading-tight text-white">
                        Pakistan's Homeopathic Healthcare Network
                    </h1>

                    <p class="text-base sm:text-lg text-white/80 max-w-2xl leading-relaxed">
                        Discover qualified homeopathic practitioners, trusted clinics, and authentic homeopathic medical stores across Karachi, Lahore, Islamabad, Rawalpindi, Faisalabad, and Multan.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="{{ route('doctors.index') }}" class="px-6 py-3.5 rounded-xl bg-[#C5A66A] text-[#123F3B] font-semibold text-sm hover:bg-[#d3b67c] shadow-sm transition-colors">
                            Find a Doctor
                        </a>
                        <a href="{{ route('doctors.register') }}" class="px-6 py-3.5 rounded-xl bg-white/10 text-white border border-white/25 font-semibold text-sm hover:bg-white/20 transition-colors">
                            Join as a Doctor
                        </a>
                    </div>
                </div>

                {{-- Doctor Search Card --}}
                <div class="lg:col-span-5">
                    <div class="bg-white text-[#263632] rounded-2xl p-6 sm:p-8 shadow-xl border border-[#123F3B]/10">
                        <div class="mb-5">
                            <h2 class="text-lg font-bold text-[#123F3B]">Search Homeopathic Doctors</h2>
                            <p class="text-sm text-[#263632]/70 mt-1">Filter practitioners by city and area of practice.</p>
                        </div>

                        <form wire:submit="searchDoctors" class="space-y-4">
                            <div>
                                <label for="hero-city" class="block text-xs font-semibold uppercase tracking-wider text-[#123F3B]/75 mb-1.5">City</label>
                                <select id="hero-city" wire:model="city" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/60 px-4 py-3 text-sm text-[#263632] focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                                    <option value="">All Cities in Pakistan</option>
                                    @foreach($cities as $c)
                                        <option value="{{ $c }}">{{ $c }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="hero-specialty" class="block text-xs font-semibold uppercase tracking-wider text-[#123F3B]/75 mb-1.5">Specialty / Condition</label>
                                <select id="hero-specialty" wire:model="specialty" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/60 px-4 py-3 text-sm text-[#263632] focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                                    <option value="">All Specialties</option>
                                    @foreach($specialties as $s)
                                        <option value="{{ $s }}">{{ $s }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="w-full py-3.5 px-5 rounded-xl bg-[#16766D] text-white font-semibold text-sm hover:bg-[#123F3B] transition-colors flex items-center justify-center gap-2 shadow-sm cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                                <span>Search Doctors</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Three Category Cards --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <a href="{{ route('doctors.index') }}" class="group bg-white rounded-2xl p-6 shadow-md border border-[#123F3B]/10 hover:border-[#16766D]/40 hover:shadow-lg transition-all">
                <div class="flex items-start justify-between">
                    <div class="w-12 h-12 rounded-xl bg-[#123F3B]/8 text-[#123F3B] flex items-center justify-center group-hover:bg-[#16766D] group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-[#F7F5EF] text-[#123F3B]">{{ $counts['doctors'] }} Listed</span>
                </div>
                <h3 class="mt-4 text-lg font-bold text-[#123F3B] group-hover:text-[#16766D]">Homeopathic Doctors</h3>
                <p class="mt-1.5 text-sm text-[#263632]/75 leading-relaxed">Browse approved practitioners by city, qualification, NCH status, and areas of practice.</p>
                <span class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-[#16766D]">
                    Explore Doctors
                    <svg class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </span>
            </a>

            <a href="{{ route('clinics.index') }}" class="group bg-white rounded-2xl p-6 shadow-md border border-[#123F3B]/10 hover:border-[#16766D]/40 hover:shadow-lg transition-all">
                <div class="flex items-start justify-between">
                    <div class="w-12 h-12 rounded-xl bg-[#123F3B]/8 text-[#123F3B] flex items-center justify-center group-hover:bg-[#16766D] group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-[#F7F5EF] text-[#123F3B]">{{ $counts['clinics'] }} Centers</span>
                </div>
                <h3 class="mt-4 text-lg font-bold text-[#123F3B] group-hover:text-[#16766D]">Clinics & Medical Centers</h3>
                <p class="mt-1.5 text-sm text-[#263632]/75 leading-relaxed">Locate dedicated homeopathic clinics, consultation hours, and specialized care centers.</p>
                <span class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-[#16766D]">
                    View Clinics
                    <svg class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </span>
            </a>

            <a href="{{ route('stores.index') }}" class="group bg-white rounded-2xl p-6 shadow-md border border-[#123F3B]/10 hover:border-[#16766D]/40 hover:shadow-lg transition-all">
                <div class="flex items-start justify-between">
                    <div class="w-12 h-12 rounded-xl bg-[#123F3B]/8 text-[#123F3B] flex items-center justify-center group-hover:bg-[#16766D] group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                    </div>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-[#F7F5EF] text-[#123F3B]">{{ $counts['stores'] }} Stores</span>
                </div>
                <h3 class="mt-4 text-lg font-bold text-[#123F3B] group-hover:text-[#16766D]">Homeopathic Medical Stores</h3>
                <p class="mt-1.5 text-sm text-[#263632]/75 leading-relaxed">Find pharmacies stocking Schwabe, Masood, Dr. Reckeweg, Kent, and local remedies.</p>
                <span class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-[#16766D]">
                    Browse Stores
                    <svg class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </span>
            </a>
        </div>
    </section>

    {{-- How It Works --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="text-xs font-semibold uppercase tracking-widest text-[#16766D]">Simple & Transparent</span>
            <h2 class="mt-2 text-2xl sm:text-3xl font-bold text-[#123F3B]">How HOMEOCARE Works</h2>
            <p class="mt-3 text-sm sm:text-base text-[#263632]/75">A structured workflow designed to help Pakistani families find trusted homeopathic care in minutes.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center mb-12">
            <div class="lg:col-span-7 overflow-hidden rounded-3xl shadow-md border border-[#123F3B]/10 bg-white">
                <img src="{{ asset('images/hero-consultation.jpg') }}" alt="Homeopathic doctor consulting with a patient in a calm modern clinic" class="w-full h-72 sm:h-96 object-cover" loading="lazy">
            </div>
            <div class="lg:col-span-5 grid grid-cols-1 gap-5">
                <div class="overflow-hidden rounded-2xl shadow-sm border border-[#123F3B]/10 bg-white">
                    <img src="{{ asset('images/patient-care.jpg') }}" alt="Doctor managing patient appointment schedule on a tablet" class="w-full h-44 object-cover" loading="lazy">
                </div>
                <div class="overflow-hidden rounded-2xl shadow-sm border border-[#123F3B]/10 bg-white">
                    <img src="{{ asset('images/homeopathic-remedies.jpg') }}" alt="Classical homeopathic remedies and botanical preparations" class="w-full h-44 object-cover" loading="lazy">
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-2xl p-7 border border-[#123F3B]/10 shadow-sm">
                <div class="w-10 h-10 rounded-full bg-[#123F3B] text-[#C5A66A] font-bold text-sm flex items-center justify-center mb-5">01</div>
                <h3 class="text-base font-bold text-[#123F3B]">Search by City & Specialty</h3>
                <p class="mt-2 text-sm text-[#263632]/75 leading-relaxed">Select your city across Pakistan and filter practitioners by condition, clinic name, or qualification.</p>
            </div>
            <div class="bg-white rounded-2xl p-7 border border-[#123F3B]/10 shadow-sm">
                <div class="w-10 h-10 rounded-full bg-[#123F3B] text-[#C5A66A] font-bold text-sm flex items-center justify-center mb-5">02</div>
                <h3 class="text-base font-bold text-[#123F3B]">Review Profile & NCH Status</h3>
                <p class="mt-2 text-sm text-[#263632]/75 leading-relaxed">Inspect qualifications, clinic timings, consultation availability, and transparent NCH verification status.</p>
            </div>
            <div class="bg-white rounded-2xl p-7 border border-[#123F3B]/10 shadow-sm">
                <div class="w-10 h-10 rounded-full bg-[#123F3B] text-[#C5A66A] font-bold text-sm flex items-center justify-center mb-5">03</div>
                <h3 class="text-base font-bold text-[#123F3B]">Connect or Request Visit</h3>
                <p class="mt-2 text-sm text-[#263632]/75 leading-relaxed">Reach out directly via WhatsApp or submit an appointment request online with instant confirmation.</p>
            </div>
        </div>
    </section>

    {{-- Featured Doctors --}}
    <section class="bg-white border-y border-[#123F3B]/10 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-widest text-[#16766D]">Sample Directory</span>
                    <h2 class="mt-2 text-2xl sm:text-3xl font-bold text-[#123F3B]">Featured Homeopathic Doctors</h2>
                    <p class="mt-1.5 text-sm text-[#263632]/70">Demonstrating verified and approved practitioner profiles across major Pakistani cities.</p>
                </div>
                <a href="{{ route('doctors.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#16766D] hover:text-[#123F3B]">
                    View Full Directory
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($featuredDoctors as $doctor)
                    <div class="bg-[#F7F5EF]/60 rounded-2xl p-6 border border-[#123F3B]/10 flex flex-col justify-between hover:shadow-md transition-shadow">
                        <div>
                            <div class="flex items-start justify-between gap-3">
                                <div class="w-12 h-12 rounded-xl bg-[#123F3B] text-[#C5A66A] font-bold flex items-center justify-center text-sm shrink-0">
                                    {{ $doctor->initials }}
                                </div>
                                <div class="flex flex-wrap justify-end gap-1.5">
                                    @if($doctor->is_demo)
                                        <span class="text-[10px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded-full bg-[#C5A66A]/20 text-[#123F3B]">Sample Data</span>
                                    @endif
                                    @if($doctor->isNchVerified())
                                        <span class="text-[10px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded-full bg-[#16766D]/15 text-[#16766D]">NCH Verified (Demo)</span>
                                    @else
                                        <span class="text-[10px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">NCH Unverified</span>
                                    @endif
                                </div>
                            </div>

                            <h3 class="mt-4 text-base font-bold text-[#123F3B]">{{ $doctor->full_name }}</h3>
                            <p class="text-xs font-medium text-[#16766D] mt-0.5">{{ $doctor->qualification }}</p>
                            <p class="text-xs text-[#263632]/70 mt-2 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-[#C5A66A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $doctor->city }} &bull; {{ $doctor->clinic_name }}
                            </p>
                        </div>

                        <div class="mt-5 pt-4 border-t border-[#123F3B]/10">
                            <a href="{{ route('doctors.show', $doctor->slug) }}" class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-white border border-[#123F3B]/15 text-sm font-semibold text-[#123F3B] hover:bg-[#123F3B] hover:text-white transition-colors">
                                View Profile
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Why Choose HOMEOCARE & Benefits --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 space-y-12">
        {{-- Popular Cities --}}
        <div class="bg-white rounded-3xl p-7 sm:p-8 border border-[#123F3B]/10 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <span class="text-xs font-semibold uppercase tracking-widest text-[#16766D]">Popular Cities</span>
                <h2 class="mt-1 text-xl font-bold text-[#123F3B]">Search Doctors & Clinics by City</h2>
            </div>
            <div class="flex flex-wrap gap-2.5">
                @foreach($cities as $cityItem)
                    <a href="{{ route('doctors.index', ['city' => $cityItem]) }}" class="px-4 py-2 rounded-xl bg-[#F7F5EF] border border-[#123F3B]/10 text-xs font-semibold text-[#123F3B] hover:bg-[#123F3B] hover:text-white transition-colors">
                        {{ $cityItem }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Benefits for Patients & Doctors --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-3xl p-7 border border-[#123F3B]/10 shadow-sm space-y-4">
                <span class="text-xs font-semibold uppercase tracking-widest text-[#16766D]">For Patients</span>
                <h3 class="text-xl font-bold text-[#123F3B]">Clear, Honest Healthcare Discovery</h3>
                <ul class="space-y-2 text-sm text-[#263632]/80">
                    <li>&bull; Search both HOMEOCARE registered doctors and external clinic listings in one place.</li>
                    <li>&bull; Book real-time available consultation slots with zero double-booking.</li>
                    <li>&bull; Track appointments and submit verified feedback from your Patient Portal.</li>
                </ul>
                <div class="pt-2 flex flex-wrap gap-3">
                    <a href="{{ route('doctors.index') }}" class="px-4 py-2.5 rounded-xl bg-[#123F3B] text-white text-xs font-semibold hover:bg-[#16766D]">Book an Appointment</a>
                    <a href="{{ route('patient.register') }}" class="px-4 py-2.5 rounded-xl border border-[#123F3B]/20 text-[#123F3B] text-xs font-semibold hover:bg-[#F7F5EF]">Create Patient Account</a>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-7 border border-[#123F3B]/10 shadow-sm space-y-4">
                <span class="text-xs font-semibold uppercase tracking-widest text-[#16766D]">For Homeopathic Doctors</span>
                <h3 class="text-xl font-bold text-[#123F3B]">Grow & Organize Your Practice</h3>
                <ul class="space-y-2 text-sm text-[#263632]/80">
                    <li>&bull; Guided onboarding checklist, weekly availability rules, and clinic holiday blocking.</li>
                    <li>&bull; Dedicated NCH document verification workflow separate from directory listing.</li>
                    <li>&bull; Manage patient appointments, verified reviews, and subscription plans in one portal.</li>
                </ul>
                <div class="pt-2 flex flex-wrap gap-3">
                    <a href="{{ route('doctors.register') }}" class="px-4 py-2.5 rounded-xl bg-[#16766D] text-white text-xs font-semibold hover:bg-[#123F3B]">Join as a Doctor</a>
                    <a href="{{ route('how-it-works') }}" class="px-4 py-2.5 rounded-xl border border-[#123F3B]/20 text-[#123F3B] text-xs font-semibold hover:bg-[#F7F5EF]">How It Works</a>
                </div>
            </div>
        </div>

        <div class="bg-[#123F3B] rounded-3xl p-8 sm:p-12 text-white grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-5 space-y-4">
                <span class="text-xs font-semibold uppercase tracking-widest text-[#C5A66A]">Why Choose HOMEOCARE</span>
                <h2 class="text-2xl sm:text-3xl font-bold leading-snug">Built for Trust, Clarity, and Accessible Care Across Pakistan.</h2>
                <p class="text-sm text-white/80 leading-relaxed">
                    We separate platform listing approval from independent NCH registration verification so patients always see accurate, honest credential status.
                </p>
                <div class="pt-2">
                    <a href="{{ route('doctors.register') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#C5A66A] text-[#123F3B] font-semibold text-sm hover:bg-[#d3b67c] transition-colors">
                        Register Your Practice
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="bg-white/8 rounded-2xl p-5 border border-white/10">
                    <h3 class="font-semibold text-[#C5A66A] text-sm">Honest Verification Status</h3>
                    <p class="mt-1.5 text-xs text-white/75 leading-relaxed">Approved listings never falsely claim NCH verification until independently reviewed by administrators.</p>
                </div>
                <div class="bg-white/8 rounded-2xl p-5 border border-white/10">
                    <h3 class="font-semibold text-[#C5A66A] text-sm">Major Cities Covered</h3>
                    <p class="mt-1.5 text-xs text-white/75 leading-relaxed">Search practitioners, clinics, and stores in Karachi, Lahore, Islamabad, Rawalpindi, Faisalabad, and Multan.</p>
                </div>
                <div class="bg-white/8 rounded-2xl p-5 border border-white/10">
                    <h3 class="font-semibold text-[#C5A66A] text-sm">Direct Patient Connection</h3>
                    <p class="mt-1.5 text-xs text-white/75 leading-relaxed">One-click WhatsApp contact and online appointment requests without unnecessary middlemen.</p>
                </div>
                <div class="bg-white/8 rounded-2xl p-5 border border-white/10">
                    <h3 class="font-semibold text-[#C5A66A] text-sm">Complete Ecosystem</h3>
                    <p class="mt-1.5 text-xs text-white/75 leading-relaxed">Uniting doctors, clinics, and homeopathic medical stores in one cohesive healthcare platform.</p>
                </div>
            </div>
        </div>
    </section>
</div>
