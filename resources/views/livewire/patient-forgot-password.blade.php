<div class="max-w-md mx-auto px-4 sm:px-6 py-16">
    <div class="bg-white rounded-3xl p-8 shadow-sm border border-[#123F3B]/10 space-y-6">
        <div class="text-center">
            <h1 class="text-2xl font-bold text-[#123F3B]">Reset Password</h1>
            <p class="text-xs text-[#263632]/70 mt-1">Enter your registered email to receive a password reset link.</p>
        </div>

        @if($linkSent)
            <div class="p-4 rounded-xl bg-[#16766D]/10 border border-[#16766D]/30 text-xs text-[#123F3B] leading-relaxed">
                If an account exists for <strong>{{ $email }}</strong>, a password reset link has been sent.
            </div>
        @else
            <form wire:submit="sendResetLink" class="space-y-4">
                <div>
                    <label for="forgot-email" class="block text-xs font-semibold text-[#123F3B] mb-1">Email Address</label>
                    <input id="forgot-email" type="email" wire:model="email" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="you@example.com">
                    @error('email') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-[#123F3B] text-white text-sm font-semibold hover:bg-[#16766D] transition-colors cursor-pointer">
                    Send Reset Link
                </button>
            </form>
        @endif

        <div class="pt-4 border-t border-[#123F3B]/10 text-center text-xs">
            <a href="{{ route('patient.login') }}" class="font-semibold text-[#16766D] hover:underline">Back to Patient Login</a>
        </div>
    </div>
</div>
