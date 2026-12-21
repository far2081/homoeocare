<div class="max-w-md mx-auto px-4 sm:px-6 py-16">
    <div class="bg-white rounded-3xl p-8 shadow-sm border border-[#123F3B]/10 space-y-6">
        <div class="text-center">
            <div class="w-12 h-12 mx-auto rounded-xl bg-[#123F3B] text-[#C5A66A] flex items-center justify-center mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <h1 class="text-2xl font-bold text-[#123F3B]">Doctor Portal Login</h1>
            <p class="text-xs text-[#263632]/70 mt-1">Sign in to manage your clinic profile and patient appointments.</p>
        </div>

        @if($errorMessage)
            <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 font-medium">
                {{ $errorMessage }}
            </div>
        @endif

        <form wire:submit="login" class="space-y-4">
            <div>
                <label for="doc-login-email" class="block text-xs font-semibold text-[#123F3B] mb-1">Registered Email</label>
                <input id="doc-login-email" type="email" wire:model="email" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="doctor@clinic.pk">
                @error('email') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="doc-login-password" class="block text-xs font-semibold text-[#123F3B] mb-1">Password</label>
                <input id="doc-login-password" type="password" wire:model="password" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="••••••••">
                @error('password') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#123F3B] text-white text-sm font-semibold hover:bg-[#16766D] transition-colors cursor-pointer">
                Sign In to Doctor Portal
            </button>
        </form>

        <div class="pt-4 border-t border-[#123F3B]/10 text-center text-xs text-[#263632]/75">
            Not registered yet?
            <a href="{{ route('doctors.register') }}" class="font-semibold text-[#16766D] hover:text-[#123F3B] underline">
                Join as a Doctor
            </a>
        </div>
    </div>
</div>
