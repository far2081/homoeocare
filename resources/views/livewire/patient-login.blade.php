<div class="max-w-md mx-auto px-4 sm:px-6 py-16">
    <div class="bg-white rounded-3xl p-8 shadow-sm border border-[#123F3B]/10 space-y-6">
        <div class="text-center">
            <div class="w-12 h-12 mx-auto rounded-xl bg-[#123F3B] text-[#C5A66A] flex items-center justify-center mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h1 class="text-2xl font-bold text-[#123F3B]">Patient Portal Login</h1>
            <p class="text-xs text-[#263632]/70 mt-1">Sign in to view your appointments, history, and profile.</p>
        </div>

        @if($errorMessage)
            <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 font-medium">
                {{ $errorMessage }}
            </div>
        @endif

        <form wire:submit="login" class="space-y-4">
            <div>
                <label for="pat-login-email" class="block text-xs font-semibold text-[#123F3B] mb-1">Email Address</label>
                <input id="pat-login-email" type="email" wire:model="email" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="you@example.com">
                @error('email') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="pat-login-password" class="block text-xs font-semibold text-[#123F3B]">Password</label>
                    <a href="{{ route('patient.password.request') }}" class="text-xs font-medium text-[#16766D] hover:underline">Forgot password?</a>
                </div>
                <input id="pat-login-password" type="password" wire:model="password" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="••••••••">
                @error('password') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#123F3B] text-white text-sm font-semibold hover:bg-[#16766D] transition-colors cursor-pointer">
                Sign In to Patient Portal
            </button>
        </form>

        <div class="pt-4 border-t border-[#123F3B]/10 text-center text-xs text-[#263632]/75">
            New to HOMEOCARE Pakistan?
            <a href="{{ route('patient.register') }}" class="font-semibold text-[#16766D] hover:text-[#123F3B] underline">
                Create a Patient Account
            </a>
        </div>
    </div>
</div>
