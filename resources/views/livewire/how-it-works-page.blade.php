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

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-white rounded-2xl p-6 border border-[#123F3B]/10 shadow-sm">
                <span class="text-xs font-bold text-[#C5A66A]">STEP 01</span>
                <h3 class="mt-2 font-bold text-[#123F3B]">Registration</h3>
                <p class="mt-1.5 text-xs text-[#263632]/75 leading-relaxed">Submit your account, clinic details, qualification, and NCH registration number through our online registration form.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-[#123F3B]/10 shadow-sm">
                <span class="text-xs font-bold text-[#C5A66A]">STEP 02</span>
                <h3 class="mt-2 font-bold text-[#123F3B]">Document Verification</h3>
                <p class="mt-1.5 text-xs text-[#263632]/75 leading-relaxed">Upload private NCH and qualification certificates (PDF/JPG/PNG). These are reviewed separately by our administrators.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-[#123F3B]/10 shadow-sm">
                <span class="text-xs font-bold text-[#C5A66A]">STEP 03</span>
                <h3 class="mt-2 font-bold text-[#123F3B]">Super Admin Approval</h3>
                <p class="mt-1.5 text-xs text-[#263632]/75 leading-relaxed">Super Admin reviews your listing application and credential documents before approving directory publication.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-[#123F3B]/10 shadow-sm">
                <span class="text-xs font-bold text-[#C5A66A]">STEP 04</span>
                <h3 class="mt-2 font-bold text-[#123F3B]">Profile Publication</h3>
                <p class="mt-1.5 text-xs text-[#263632]/75 leading-relaxed">Approved profiles appear in the public directory with accurate verification status, clinic details, and specialties.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-[#123F3B]/10 shadow-sm">
                <span class="text-xs font-bold text-[#C5A66A]">STEP 05</span>
                <h3 class="mt-2 font-bold text-[#123F3B]">Appointments & Practice</h3>
                <p class="mt-1.5 text-xs text-[#263632]/75 leading-relaxed">Configure availability, clinic branches, staff roles, consultations, multi-medicine prescriptions, and receipts.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-[#123F3B]/10 shadow-sm">
                <span class="text-xs font-bold text-[#C5A66A]">STEP 06</span>
                <h3 class="mt-2 font-bold text-[#123F3B]">Subscription Process</h3>
                <p class="mt-1.5 text-xs text-[#263632]/75 leading-relaxed">Review available plans or eligible trials in your Doctor Portal and submit manual payment verification when upgrading.</p>
            </div>
        </div>

        <div class="bg-[#F7F5EF] border border-[#123F3B]/15 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs text-[#263632]/85">
            <p>
                <strong>Important Disclaimer:</strong> HOMEOCARE Pakistan registration is separate from NCH registration. HOMEOCARE Pakistan is an independent healthcare platform and is not officially affiliated with or endorsed by NCH.
            </p>
            <a href="{{ route('doctors.register') }}" class="px-5 py-2.5 rounded-xl bg-[#123F3B] text-white font-semibold hover:bg-[#16766D] transition-colors shrink-0 text-center">
                Start Doctor Registration
            </a>
        </div>
    </section>
</div>
