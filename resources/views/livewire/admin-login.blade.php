<div class="max-w-md mx-auto px-4 sm:px-6 py-16">
    <div class="bg-white rounded-3xl p-8 shadow-sm border border-[#123F3B]/10 space-y-6">
        <div class="text-center">
            <div class="w-12 h-12 mx-auto rounded-xl bg-[#123F3B] text-[#C5A66A] flex items-center justify-center mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>
            <h1 class="text-2xl font-bold text-[#123F3B]">Admin Portal Login</h1>
            <p class="text-xs text-[#263632]/70 mt-1">HOMEOCARE Pakistan &bull; Local MVP Demo Access</p>
        </div>

        @if($errorMessage)
            <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 font-medium">
                {{ $errorMessage }}
            </div>
        @endif

        <form wire:submit="login" class="space-y-4">
            <div>
                <label for="admin-email" class="block text-xs font-semibold text-[#123F3B] mb-1">Admin Email</label>
                <input id="admin-email" type="email" wire:model="email" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="admin@homeocare.pk">
                @error('email') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="admin-password" class="block text-xs font-semibold text-[#123F3B] mb-1">Password</label>
                <input id="admin-password" type="password" wire:model="password" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/40 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]" placeholder="••••••••">
                @error('password') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#123F3B] text-white text-sm font-semibold hover:bg-[#16766D] transition-colors cursor-pointer">
                Sign In to Admin Dashboard
            </button>
        </form>

        @if(app()->environment('local'))
            <div class="pt-4 border-t border-[#123F3B]/10 bg-[#F7F5EF]/80 rounded-2xl p-4 space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-[#16766D]">Demo Mode Credentials</span>
                    <button type="button" wire:click="fillDemoCredentials" class="text-xs font-semibold text-[#123F3B] underline hover:text-[#16766D] cursor-pointer">
                        Auto-fill
                    </button>
                </div>
                <div class="text-xs text-[#263632]/80 space-y-1">
                    <p>Email: <code class="px-1.5 py-0.5 rounded bg-white border border-[#123F3B]/10 font-mono">admin@homeocare.pk</code></p>
                    <p>Password: <code class="px-1.5 py-0.5 rounded bg-white border border-[#123F3B]/10 font-mono">password123</code></p>
                </div>
                <p class="text-[11px] text-[#263632]/65">Provided for local MVP demonstration only — not for production use.</p>
            </div>
        @endif
    </div>
</div>
