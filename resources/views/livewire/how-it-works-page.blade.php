<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-14">
    <div class="bg-[#123F3B] text-white rounded-3xl p-8 sm:p-12">
        <span class="text-xs font-semibold uppercase tracking-widest text-[#C5A66A]">Platform Guide</span>
        <h1 class="mt-2 text-3xl sm:text-4xl font-bold">How HOMEOCARE Pakistan Works</h1>
        <p class="mt-3 text-sm sm:text-base text-white/80 max-w-2xl leading-relaxed">
            Whether you are a patient looking for homeopathic care or a qualified practitioner joining our network, here is how every step works transparently.
        </p>
    </div>

    {{-- Patient Journey --}}
    <section class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <span class="text-xs font-semibold uppercase tracking-widest text-[#16766D]">For Patients</span>
                <h2 class="text-2xl font-bold text-[#123F3B]">Finding & Booking Homeopathic Care</h2>
            </div>
            <a href="{{ route('doctors.index') }}" class="px-5 py-2.5 rounded-xl bg-[#123F3B] text-white text-xs font-semibold hover:bg-[#16766D] transition-colors self-start">
                Search Doctors & Clinics
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
            <div class="bg-white rounded-2xl p-6 border border-[#123F3B]/10 shadow-sm">
                <span class="text-xs font-bold text-[#C5A66A]">STEP 01</span>
                <h3 class="mt-2 font-bold text-[#123F3B]">Search by City or Area</h3>
                <p class="mt-1.5 text-xs text-[#263632]/75 leading-relaxed">Filter approved HOMEOCARE doctors and publicly listed external clinics across Pakistani cities.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-[#123F3B]/10 shadow-sm">
                <span class="text-xs font-bold text-[#C5A66A]">STEP 02</span>
                <h3 class="mt-2 font-bold text-[#123F3B]">Check Verification & Ratings</h3>
                <p class="mt-1.5 text-xs text-[#263632]/75 leading-relaxed">Review qualifications, NCH verification status, and genuine approved patient reviews.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-[#123F3B]/10 shadow-sm">
                <span class="text-xs font-bold text-[#C5A66A]">STEP 03</span>
                <h3 class="mt-2 font-bold text-[#123F3B]">Book an Available Slot</h3>
                <p class="mt-1.5 text-xs text-[#263632]/75 leading-relaxed">Select an open consultation date and time slot with a registered HOMEOCARE doctor—no double booking.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-[#123F3B]/10 shadow-sm">
                <span class="text-xs font-bold text-[#C5A66A]">STEP 04</span>
                <h3 class="mt-2 font-bold text-[#123F3B]">Track in Patient Portal</h3>
                <p class="mt-1.5 text-xs text-[#263632]/75 leading-relaxed">View confirmations, manage upcoming visits, and leave verified feedback after completed consultations.</p>
            </div>
        </div>
    </section>

    {{-- Doctor Journey --}}
    <section class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <span class="text-xs font-semibold uppercase tracking-widest text-[#16766D]">For Practitioners</span>
                <h2 class="text-2xl font-bold text-[#123F3B]">Joining & Getting NCH Verified</h2>
            </div>
            <a href="{{ route('doctors.register') }}" class="px-5 py-2.5 rounded-xl bg-[#16766D] text-white text-xs font-semibold hover:bg-[#123F3B] transition-colors self-start">
                Join as a Doctor
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
            <div class="bg-white rounded-2xl p-6 border border-[#123F3B]/10 shadow-sm">
                <span class="text-xs font-bold text-[#C5A66A]">STEP 01</span>
                <h3 class="mt-2 font-bold text-[#123F3B]">Submit Application</h3>
                <p class="mt-1.5 text-xs text-[#263632]/75 leading-relaxed">Register with your clinic details, qualification, NCH number, and optional supporting certificates.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-[#123F3B]/10 shadow-sm">
                <span class="text-xs font-bold text-[#C5A66A]">STEP 02</span>
                <h3 class="mt-2 font-bold text-[#123F3B]">Directory Approval</h3>
                <p class="mt-1.5 text-xs text-[#263632]/75 leading-relaxed">Administrators review your application before publishing your profile to the public directory.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-[#123F3B]/10 shadow-sm">
                <span class="text-xs font-bold text-[#C5A66A]">STEP 03</span>
                <h3 class="mt-2 font-bold text-[#123F3B]">Separate NCH Verification</h3>
                <p class="mt-1.5 text-xs text-[#263632]/75 leading-relaxed">Upload private NCH certificates in the Doctor Portal for dedicated administrative verification review.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-[#123F3B]/10 shadow-sm">
                <span class="text-xs font-bold text-[#C5A66A]">STEP 04</span>
                <h3 class="mt-2 font-bold text-[#123F3B]">Manage Schedule & Care</h3>
                <p class="mt-1.5 text-xs text-[#263632]/75 leading-relaxed">Configure weekly hours, holidays, and confirm or complete patient appointments from your dashboard.</p>
            </div>
        </div>
    </section>
</div>
