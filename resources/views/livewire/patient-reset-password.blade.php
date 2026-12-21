<div class="max-w-md mx-auto px-4 sm:px-6 py-16">
    <div class="bg-white rounded-3xl p-8 shadow-sm border border-[#123F3B]/10 space-y-6">
        <div class="text-center">
            <h1 class="text-2xl font-bold text-[#123F3B]">Choose New Password</h1>
            <p class="text-xs text-[#263632]/70 mt-1">Enter your email and a new password for your HOMEOCARE account.</p>
        </div>

        @if($errorMessage)
            <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 font-medium">
                {{ $errorMessage }}
            </div>
        @endif

        <form wire:submit="resetPassword" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-[#123F3B] mb-1">Email Address</label>
                <input type="email" wire:model="email" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                @error('email') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#123F3B] mb-1">New Password (min 8 characters)</label>
                <input type="password" wire:model="password" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                @error('password') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-[#123F3B] mb-1">Confirm New Password</label>
                <input type="password" wire:model="password_confirmation" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#123F3B] text-white text-sm font-semibold hover:bg-[#16766D] transition-colors cursor-pointer">
                Reset Password
            </button>
        </form>
    </div>
</div>
