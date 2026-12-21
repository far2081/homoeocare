@component('layouts.app', ['title' => 'Privacy Policy — HOMEOCARE Pakistan'])
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div class="bg-white rounded-3xl p-8 sm:p-10 border border-[#123F3B]/10 shadow-sm space-y-6">
        <div>
            <span class="text-xs font-semibold uppercase tracking-widest text-[#16766D]">Legal & Privacy</span>
            <h1 class="mt-1 text-3xl font-bold text-[#123F3B]">Privacy Policy</h1>
            <p class="mt-2 text-xs text-[#263632]/65">HOMEOCARE Pakistan &bull; Effective {{ date('Y') }}</p>
        </div>

        <div class="space-y-5 text-sm text-[#263632]/85 leading-relaxed">
            <section>
                <h2 class="text-base font-bold text-[#123F3B] mb-1.5">1. Information We Collect</h2>
                <p>We collect account details provided during registration (name, email, phone number) and appointment request details submitted by patients. Doctors submitting NCH verification documents or payment receipts provide files strictly for administrative review.</p>
            </section>

            <section>
                <h2 class="text-base font-bold text-[#123F3B] mb-1.5">2. How Information Is Used</h2>
                <p>Patient contact details are shared only with the selected treating clinic to coordinate appointments. Public reviews display anonymized author initials and never publish patient phone numbers or email addresses.</p>
            </section>

            <section>
                <h2 class="text-base font-bold text-[#123F3B] mb-1.5">3. Private Document Storage</h2>
                <p>Doctor verification certificates and payment proofs are stored outside the public web directory and are accessible only to the submitting doctor and authorized platform administrators.</p>
            </section>

            <section>
                <h2 class="text-base font-bold text-[#123F3B] mb-1.5">4. External Clinic Listings</h2>
                <p>When external clinic listings are shown via authorized places APIs, HOMEOCARE Pakistan does not sell or permanently republish third-party directory databases. Clicking external map or website links is subject to the respective provider's privacy terms.</p>
            </section>
        </div>
    </div>
</div>
@endcomponent
