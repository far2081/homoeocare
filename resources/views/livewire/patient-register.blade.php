<div class="max-w-md mx-auto px-4 sm:px-6 py-14">
    <div class="bg-white rounded-3xl p-8 shadow-sm border border-[#123F3B]/10 space-y-6">
        <div class="text-center">
            <div class="w-12 h-12 mx-auto rounded-xl bg-[#123F3B] text-[#C5A66A] flex items-center justify-center mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            </div>
            <h1 class="text-2xl font-bold text-[#123F3B]">Create Patient Account</h1>
            <p class="text-xs text-[#263632]/70 mt-1">Track your appointments and manage your care with HOMEOCARE Pakistan.</p>
        </div>

        @if(!$registrationOpen)
            <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800 text-center">
                New patient registration is currently paused by the administrator.
            </div>
        @else
        <form wire:submit="register" class="space-y-4">
            <div>
                <label for="pat-reg-name" class="block text-xs font-semibold text-[#123F3B] mb-1">Full Name *</label>
                <input id="pat-reg-name" type="text" wire:model="name" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="e.g. Fatima Zahra">
                @error('name') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="pat-reg-email" class="block text-xs font-semibold text-[#123F3B] mb-1">Email Address *</label>
                <input id="pat-reg-email" type="email" wire:model="email" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="you@example.com">
                @error('email') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="pat-reg-phone" class="block text-xs font-semibold text-[#123F3B] mb-1">Phone Number *</label>
                <input id="pat-reg-phone" type="text" wire:model="phone" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="0300-1234567">
                @error('phone') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="pat-reg-pass" class="block text-xs font-semibold text-[#123F3B] mb-1">Password (min 8 characters) *</label>
                <input id="pat-reg-pass" type="password" wire:model="password" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="••••••••">
                @error('password') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="pat-reg-pass-confirm" class="block text-xs font-semibold text-[#123F3B] mb-1">Confirm Password *</label>
                <input id="pat-reg-pass-confirm" type="password" wire:model="password_confirmation" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="••••••••">
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#123F3B] text-white text-sm font-semibold hover:bg-[#16766D] transition-colors cursor-pointer">
                Create Patient Account
            </button>
        </form>
        @endif

        <div class="pt-4 border-t border-[#123F3B]/10 text-center text-xs text-[#263632]/75">
            Already have a patient account?
            <a href="{{ route('patient.login') }}" class="font-semibold text-[#16766D] hover:text-[#123F3B] underline">
                Sign In
            </a>
        </div>
    </div>
</div>
