<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
    <div class="bg-[#123F3B] text-white rounded-3xl p-8 sm:p-12">
        <span class="text-xs font-semibold uppercase tracking-widest text-[#C5A66A]">About HOMEOCARE Pakistan</span>
        <h1 class="mt-2 text-3xl sm:text-4xl font-bold">Connecting Pakistan's Homeopathic Ecosystem</h1>
        <p class="mt-4 text-sm sm:text-base text-white/80 max-w-3xl leading-relaxed">
            HOMEOCARE Pakistan is a healthcare technology platform designed to bridge the gap between patients seeking classical homeopathic care and qualified practitioners, clinics, and medical stores across the country.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="overflow-hidden rounded-3xl border border-[#123F3B]/10 shadow-sm bg-white">
            <img src="{{ asset('images/hero-consultation.jpg') }}" alt="Compassionate homeopathic consultation in a modern clinic" class="w-full h-64 object-cover" loading="lazy">
        </div>
        <div class="overflow-hidden rounded-3xl border border-[#123F3B]/10 shadow-sm bg-white">
            <img src="{{ asset('images/homeopathic-remedies.jpg') }}" alt="Natural homeopathic remedies and consultation notes" class="w-full h-64 object-cover" loading="lazy">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl p-7 border border-[#123F3B]/10 shadow-sm">
            <h2 class="text-lg font-bold text-[#123F3B]">Our Mission</h2>
            <p class="mt-2.5 text-sm text-[#263632]/80 leading-relaxed">
                To make finding trustworthy homeopathic doctors, neighborhood clinics, and authentic homeopathic remedies effortless for families in Karachi, Lahore, Islamabad, Rawalpindi, Faisalabad, Multan, and beyond.
            </p>
        </div>

        <div class="bg-white rounded-2xl p-7 border border-[#123F3B]/10 shadow-sm">
            <h2 class="text-lg font-bold text-[#123F3B]">Honest Verification Policy</h2>
            <p class="mt-2.5 text-sm text-[#263632]/80 leading-relaxed">
                Approving a practitioner's directory listing is strictly separated from National Council for Homeopathy (NCH) verification. Patients are always shown whether an NCH registration number is unverified, pending review, or verified.
            </p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-7 border border-[#123F3B]/10 shadow-sm space-y-4">
        <h2 class="text-lg font-bold text-[#123F3B]">Registered HOMEOCARE Doctors vs. External Clinic Listings</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm text-[#263632]/80">
            <div class="p-4 rounded-xl bg-[#F7F5EF]/70 border border-[#123F3B]/10">
                <h3 class="font-bold text-[#16766D] mb-1.5">HOMEOCARE Registered Doctors</h3>
                <p>Practitioners who have applied, been approved by our administrators, and manage their own schedules. Only registered doctors can accept online appointment requests on HOMEOCARE.</p>
            </div>
            <div class="p-4 rounded-xl bg-[#F7F5EF]/70 border border-[#123F3B]/10">
                <h3 class="font-bold text-[#123F3B] mb-1.5">External Clinic Listings</h3>
                <p>Publicly listed clinics retrieved from authorized places services to help patients discover nearby care. They are clearly labeled <strong>"External Listing – Not Verified by HOMEOCARE"</strong> and link only to external call, map, or website options.</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-8 border border-[#123F3B]/10 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
        <div>
            <h2 class="text-xl font-bold text-[#123F3B]">Are you a Homeopathic Practitioner?</h2>
            <p class="mt-1 text-sm text-[#263632]/75">Join the HOMEOCARE Pakistan directory and connect with patients in your city.</p>
        </div>
        <a href="{{ route('doctors.register') }}" class="px-6 py-3 rounded-xl bg-[#123F3B] text-white text-sm font-semibold hover:bg-[#16766D] transition-colors shrink-0">
            Join as a Doctor
        </a>
    </div>
</div>
