<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <span class="text-xs font-semibold uppercase tracking-widest text-[#16766D]">Practitioner Onboarding</span>
        <h1 class="mt-1 text-3xl font-bold text-[#123F3B]">Join HOMEOCARE Pakistan as a Doctor</h1>
        <p class="mt-2 text-sm text-[#263632]/75">
            Submit your practice details for review. All new applications enter <strong class="text-[#123F3B]">Pending Verification</strong> status until reviewed by an administrator.
        </p>
    </div>

    @if(!$applicationsOpen)
        <div class="bg-white rounded-3xl p-8 sm:p-10 shadow-sm border border-amber-200 text-center space-y-3">
            <h2 class="text-xl font-bold text-[#123F3B]">Doctor Applications Temporarily Closed</h2>
            <p class="text-sm text-[#263632]/75">New practitioner applications are currently paused by the administrator. Please check back later.</p>
        </div>
    @elseif($registered)
        <div class="bg-white rounded-3xl p-8 sm:p-10 shadow-sm border border-[#16766D]/30 text-center space-y-5">
            <div class="w-16 h-16 mx-auto rounded-full bg-[#16766D]/15 text-[#16766D] flex items-center justify-center">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h2 class="text-2xl font-bold text-[#123F3B]">Application Submitted Successfully</h2>
            <p class="text-sm text-[#263632]/80 max-w-lg mx-auto leading-relaxed">
                Thank you, <strong>{{ $submittedName }}</strong>. Your practitioner profile has been saved with status
                <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-semibold text-xs">Pending Verification</span>.
                Once an administrator approves your application in the Admin Portal, your profile will appear in the public directory.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                <a href="{{ route('doctor.login') }}" class="px-5 py-2.5 rounded-xl bg-[#16766D] text-white text-sm font-semibold hover:bg-[#123F3B]">
                    Sign In to Doctor Portal
                </a>
                <a href="{{ route('doctors.index') }}" class="px-5 py-2.5 rounded-xl border border-[#123F3B]/20 text-sm font-semibold text-[#123F3B] hover:bg-[#F7F5EF]">
                    Browse Doctor Directory
                </a>
                <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-xl bg-[#123F3B] text-white text-sm font-semibold hover:bg-[#16766D]">
                    Review in Admin Portal
                </a>
                <button type="button" wire:click="$set('registered', false)" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-[#16766D] hover:underline cursor-pointer">
                    Submit Another Application
                </button>
            </div>
        </div>
    @else
        <div class="mb-6 bg-[#F7F5EF] border border-[#123F3B]/15 rounded-2xl p-5 space-y-2.5 text-xs text-[#263632]/85">
            <h2 class="text-sm font-bold text-[#123F3B]">Before You Apply — What You Need</h2>
            <ul class="list-disc pl-5 space-y-1">
                <li><strong>Super Admin Review:</strong> All new applications enter <em>Pending Verification</em> status and are reviewed by a Super Admin before publication.</li>
                <li><strong>NCH Verification:</strong> NCH certificate verification is required to display the <em>NCH Verified</em> badge and is reviewed separately from directory listing approval.</li>
                <li><strong>Accepted Documents (Private Storage):</strong> NCH Registration Certificate and Qualification Certificate (PDF, JPG, or PNG). Uploaded documents are stored privately for authorized review only.</li>
            </ul>
            <p class="text-[11px] text-[#263632]/70 pt-1 border-t border-[#123F3B]/10">
                <strong>Independent Platform Notice:</strong> HOMEOCARE Pakistan registration is separate from NCH registration. HOMEOCARE Pakistan is not officially affiliated with or endorsed by the National Council for Homoeopathy (NCH).
            </p>
        </div>

        <div class="bg-white rounded-3xl p-6 sm:p-10 shadow-sm border border-[#123F3B]/10">
            <form wire:submit="register" class="space-y-6">
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-wider text-[#16766D] mb-4">Account & Personal Details</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="reg-name" class="block text-xs font-semibold text-[#123F3B] mb-1.5">Full Name *</label>
                            <input id="reg-name" type="text" wire:model="full_name" placeholder="e.g. Dr. Salman Ahmed" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                            @error('full_name') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="reg-phone" class="block text-xs font-semibold text-[#123F3B] mb-1.5">Phone / WhatsApp Number *</label>
                            <input id="reg-phone" type="text" wire:model="phone" placeholder="+92 300 1234567" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                            @error('phone') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="reg-email" class="block text-xs font-semibold text-[#123F3B] mb-1.5">Email Address *</label>
                            <input id="reg-email" type="email" wire:model="email" placeholder="doctor@clinic.pk" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                            @error('email') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="reg-password" class="block text-xs font-semibold text-[#123F3B] mb-1.5">Password (min 8 characters) *</label>
                            <input id="reg-password" type="password" wire:model="password" placeholder="Create a secure password" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                            @error('password') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-[#123F3B]/10">
                    <h2 class="text-sm font-semibold uppercase tracking-wider text-[#16766D] mb-4">Credentials & Practice Details</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="reg-qual" class="block text-xs font-semibold text-[#123F3B] mb-1.5">Qualification *</label>
                            <input id="reg-qual" type="text" wire:model="qualification" placeholder="e.g. BHMS, DHMS" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                            @error('qualification') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="reg-nch" class="block text-xs font-semibold text-[#123F3B] mb-1.5">NCH Registration Number *</label>
                            <input id="reg-nch" type="text" wire:model="nch_registration_number" placeholder="e.g. NCH-12345" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                            @error('nch_registration_number') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="reg-city" class="block text-xs font-semibold text-[#123F3B] mb-1.5">City *</label>
                            <select id="reg-city" wire:model="city" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                                <option value="">Select City</option>
                                @foreach($cities as $c)
                                    <option value="{{ $c }}">{{ $c }}</option>
                                @endforeach
                            </select>
                            @error('city') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="reg-clinic" class="block text-xs font-semibold text-[#123F3B] mb-1.5">Clinic Name *</label>
                            <input id="reg-clinic" type="text" wire:model="clinic_name" placeholder="e.g. Shifa Homeopathic Clinic" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                            @error('clinic_name') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="reg-address" class="block text-xs font-semibold text-[#123F3B] mb-1.5">Clinic Address *</label>
                            <input id="reg-address" type="text" wire:model="clinic_address" placeholder="Street, Sector/Block, Landmark" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                            @error('clinic_address') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="reg-areas" class="block text-xs font-semibold text-[#123F3B] mb-1.5">Areas of Practice (comma-separated) *</label>
                            <input id="reg-areas" type="text" wire:model="areas_of_practice" placeholder="e.g. Skin & Eczema, Respiratory & Asthma, Pediatric Care" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                            @error('areas_of_practice') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="reg-whatsapp" class="block text-xs font-semibold text-[#123F3B] mb-1.5">WhatsApp Number (Optional)</label>
                            <input id="reg-whatsapp" type="text" wire:model="whatsapp" placeholder="+92 300 1234567" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="reg-exp" class="block text-xs font-semibold text-[#123F3B] mb-1.5">Experience (Yrs)</label>
                                <input id="reg-exp" type="number" wire:model="experience_years" min="0" max="70" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm">
                            </div>
                            <div>
                                <label for="reg-fee" class="block text-xs font-semibold text-[#123F3B] mb-1.5">Fee (PKR)</label>
                                <input id="reg-fee" type="number" wire:model="consultation_fee" min="0" placeholder="1500" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm">
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="reg-bio" class="block text-xs font-semibold text-[#123F3B] mb-1.5">Short Professional Biography (Optional)</label>
                            <textarea id="reg-bio" wire:model="bio" rows="2" placeholder="Brief overview of your practice and clinical focus..." class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2 text-sm"></textarea>
                            @error('bio') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1.5">NCH Certificate (Optional — PDF/JPG/PNG)</label>
                            <input type="file" wire:model="nch_certificate" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs text-[#263632] file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#F7F5EF] file:text-[#123F3B]">
                            @error('nch_certificate') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1.5">Qualification Certificate (Optional — PDF/JPG/PNG)</label>
                            <input type="file" wire:model="qualification_certificate" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs text-[#263632] file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#F7F5EF] file:text-[#123F3B]">
                            @error('qualification_certificate') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-[#123F3B]/10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <p class="text-xs text-[#263632]/70">
                        Note: Listing approval and NCH credential verification are reviewed separately by HOMEOCARE administrators.
                    </p>
                    <button type="submit" wire:loading.attr="disabled" class="px-7 py-3.5 rounded-xl bg-[#123F3B] text-white text-sm font-semibold hover:bg-[#16766D] transition-colors shrink-0 cursor-pointer">
                        <span wire:loading.remove>Submit Application</span>
                        <span wire:loading>Submitting...</span>
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>
