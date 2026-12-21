<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <span class="text-xs font-semibold uppercase tracking-widest text-[#16766D]">Get in Touch</span>
        <h1 class="mt-1 text-3xl font-bold text-[#123F3B]">Contact HOMEOCARE Pakistan</h1>
        <p class="mt-2 text-sm text-[#263632]/75">Questions about doctor onboarding, clinic listings, or platform feedback? Send us a message.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-5 space-y-5">
            <div class="bg-[#123F3B] text-white rounded-2xl p-7 space-y-5">
                <h2 class="text-lg font-bold text-[#C5A66A]">Support & Coordination</h2>
                <div class="space-y-4 text-sm text-white/85">
                    @php($contactSettings = \App\Models\PlatformSetting::allSettings())
                    <div>
                        <span class="text-xs uppercase tracking-wider text-white/60 block">Email</span>
                        <span>{{ $contactSettings['contact_email'] }}</span>
                    </div>
                    <div>
                        <span class="text-xs uppercase tracking-wider text-white/60 block">Helpline</span>
                        <span>{{ $contactSettings['contact_phone'] }}</span>
                    </div>
                    <div>
                        <span class="text-xs uppercase tracking-wider text-white/60 block">Coverage</span>
                        <span>Karachi, Lahore, Islamabad, Rawalpindi, Faisalabad, Multan</span>
                    </div>
                    <div class="pt-3 border-t border-white/15 flex flex-wrap gap-2 text-xs">
                        <a href="{{ route('doctors.index') }}" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20">Find a Doctor</a>
                        <a href="{{ route('patient.login') }}" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20">Patient Login</a>
                        <a href="{{ route('doctors.register') }}" class="px-3 py-1.5 rounded-lg bg-[#C5A66A] text-[#123F3B] font-semibold">Join as a Doctor</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-7 bg-white rounded-2xl p-6 sm:p-8 shadow-sm border border-[#123F3B]/10">
            @if($sent)
                <div class="text-center py-8 space-y-4">
                    <div class="w-14 h-14 mx-auto rounded-full bg-[#16766D]/15 text-[#16766D] flex items-center justify-center">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-[#123F3B]">Message Received</h3>
                    <p class="text-sm text-[#263632]/75">Thank you for contacting HOMEOCARE Pakistan. Your inquiry has been saved for the team.</p>
                    <button type="button" wire:click="$set('sent', false)" class="px-5 py-2.5 rounded-xl bg-[#123F3B] text-white text-sm font-semibold cursor-pointer">
                        Send Another Message
                    </button>
                </div>
            @else
                <form wire:submit="submit" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Your Name *</label>
                            <input type="text" wire:model="name" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="Full name">
                            @error('name') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Email *</label>
                            <input type="email" wire:model="email" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="you@example.com">
                            @error('email') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Phone (Optional)</label>
                            <input type="text" wire:model="phone" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="0300-1234567">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#123F3B] mb-1">Subject *</label>
                            <input type="text" wire:model="subject" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="Clinic listing / Support">
                            @error('subject') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#123F3B] mb-1">Message *</label>
                        <textarea wire:model="message" rows="4" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="How can we help you?"></textarea>
                        @error('message') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="px-6 py-3 rounded-xl bg-[#123F3B] text-white text-sm font-semibold hover:bg-[#16766D] transition-colors cursor-pointer">
                        Send Message
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- FAQ Section --}}
    <section class="mt-14 bg-white rounded-3xl p-6 sm:p-10 shadow-sm border border-[#123F3B]/10 space-y-6">
        <div>
            <span class="text-xs font-semibold uppercase tracking-widest text-[#16766D]">Frequently Asked Questions</span>
            <h2 class="mt-1 text-2xl font-bold text-[#123F3B]">Common Questions for Patients & Doctors</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
            <div class="p-4 rounded-2xl bg-[#F7F5EF]/60 border border-[#123F3B]/10">
                <h3 class="font-bold text-[#123F3B]">How do I book an appointment?</h3>
                <p class="mt-1.5 text-xs text-[#263632]/80 leading-relaxed">Visit <a href="{{ route('doctors.index') }}" class="text-[#16766D] font-semibold underline">Find a Doctor</a>, open any HOMEOCARE registered doctor's profile, pick an available date and time slot, and submit your request.</p>
            </div>
            <div class="p-4 rounded-2xl bg-[#F7F5EF]/60 border border-[#123F3B]/10">
                <h3 class="font-bold text-[#123F3B]">Why do some clinics say "External Listing – Not Verified by HOMEOCARE"?</h3>
                <p class="mt-1.5 text-xs text-[#263632]/80 leading-relaxed">Those clinics are retrieved from authorized public places services to help you discover nearby options. They have not registered on HOMEOCARE and cannot accept online bookings through our platform.</p>
            </div>
            <div class="p-4 rounded-2xl bg-[#F7F5EF]/60 border border-[#123F3B]/10">
                <h3 class="font-bold text-[#123F3B]">How do doctors join and get NCH verified?</h3>
                <p class="mt-1.5 text-xs text-[#263632]/80 leading-relaxed">Practitioners apply via <a href="{{ route('doctors.register') }}" class="text-[#16766D] font-semibold underline">Join as a Doctor</a>. Directory approval and NCH document verification are reviewed separately by our administrators.</p>
            </div>
            <div class="p-4 rounded-2xl bg-[#F7F5EF]/60 border border-[#123F3B]/10">
                <h3 class="font-bold text-[#123F3B]">Can I cancel or track my appointment?</h3>
                <p class="mt-1.5 text-xs text-[#263632]/80 leading-relaxed">Yes. Sign in to the <a href="{{ route('patient.login') }}" class="text-[#16766D] font-semibold underline">Patient Portal</a> to view appointment statuses, history, and cancel eligible future bookings.</p>
            </div>
        </div>
    </section>
</div>
