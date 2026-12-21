@component('layouts.app', ['title' => 'Terms and Conditions — HOMEOCARE Pakistan'])
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div class="bg-white rounded-3xl p-8 sm:p-10 border border-[#123F3B]/10 shadow-sm space-y-6">
        <div>
            <span class="text-xs font-semibold uppercase tracking-widest text-[#16766D]">Legal & Terms</span>
            <h1 class="mt-1 text-3xl font-bold text-[#123F3B]">Terms and Conditions</h1>
            <p class="mt-2 text-xs text-[#263632]/65">HOMEOCARE Pakistan &bull; Effective {{ date('Y') }}</p>
        </div>

        <div class="space-y-5 text-sm text-[#263632]/85 leading-relaxed">
            <section>
                <h2 class="text-base font-bold text-[#123F3B] mb-1.5">1. Platform Role & Medical Disclaimer</h2>
                <p>HOMEOCARE Pakistan is a healthcare discovery and appointment scheduling platform. HOMEOCARE is not a medical authority, hospital, or regulatory council, and does not provide medical advice, diagnosis, or prescriptions.</p>
            </section>

            <section>
                <h2 class="text-base font-bold text-[#123F3B] mb-1.5">2. Registered Doctors vs. External Clinic Listings</h2>
                <p>Only approved HOMEOCARE registered doctors can accept online appointment bookings through our platform. External clinic listings displayed in search results are retrieved from authorized public places services, are clearly labeled <strong>"External Listing – Not Verified by HOMEOCARE"</strong>, and are not affiliated with or endorsed by HOMEOCARE.</p>
            </section>

            <section>
                <h2 class="text-base font-bold text-[#123F3B] mb-1.5">3. NCH Verification</h2>
                <p>Directory listing approval is separate from NCH verification. A verified badge is displayed only after an administrator reviews submitted NCH documentation; it represents an internal platform document check and not an official government endorsement.</p>
            </section>

            <section>
                <h2 class="text-base font-bold text-[#123F3B] mb-1.5">4. Appointments & Reviews</h2>
                <p>Patients may cancel eligible future appointments through the Patient Portal according to clinic policies. Only patients with completed appointments may submit reviews, which are subject to administrative moderation.</p>
            </section>
        </div>
    </div>
</div>
@endcomponent
