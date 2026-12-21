<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <span class="text-xs font-semibold uppercase tracking-widest text-[#16766D]">Pharmacy Network</span>
        <h1 class="mt-1 text-3xl font-bold text-[#123F3B]">Homeopathic Medical Stores</h1>
        <p class="mt-2 text-sm text-[#263632]/75">Locate homeopathic pharmacies stocking Schwabe, Masood, Dr. Reckeweg, Kent, and classical remedies across Pakistan.</p>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-[#123F3B]/10 mb-8 grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
        <div class="md:col-span-5">
            <label for="store-search" class="block text-xs font-semibold uppercase tracking-wider text-[#123F3B]/70 mb-1.5">Store Name or Brand</label>
            <input id="store-search" type="text" wire:model.live.debounce.300ms="search" placeholder="Search by store name, Schwabe, Masood, Kent..." class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/50 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
        </div>
        <div class="md:col-span-3">
            <label for="store-city" class="block text-xs font-semibold uppercase tracking-wider text-[#123F3B]/70 mb-1.5">City</label>
            <select id="store-city" wire:model.live="city" class="w-full rounded-xl border border-[#123F3B]/20 bg-[#F7F5EF]/50 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#16766D]">
                <option value="">All Cities</option>
                @foreach($cities as $c)
                    <option value="{{ $c }}">{{ $c }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-3">
            <label class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-xl border border-[#123F3B]/15 bg-[#F7F5EF]/50 cursor-pointer w-full">
                <input type="checkbox" wire:model.live="deliveryOnly" class="rounded text-[#16766D] focus:ring-[#16766D]">
                <span class="text-sm font-medium text-[#123F3B]">Home Delivery Available</span>
            </label>
        </div>
        <div class="md:col-span-1">
            <button type="button" wire:click="resetFilters" class="w-full py-2.5 px-3 rounded-xl border border-[#123F3B]/20 text-xs font-semibold text-[#123F3B] hover:bg-[#F7F5EF] cursor-pointer">Reset</button>
        </div>
    </div>

    @if($stores->isEmpty())
        <div class="bg-white rounded-2xl p-12 text-center border border-[#123F3B]/10">
            <h3 class="text-lg font-bold text-[#123F3B]">No medical stores match your search</h3>
            <p class="mt-1 text-sm text-[#263632]/70">Try clearing your filters to view all stores.</p>
            <button type="button" wire:click="resetFilters" class="mt-4 px-5 py-2.5 rounded-xl bg-[#123F3B] text-white text-sm font-semibold cursor-pointer">Reset Filters</button>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($stores as $store)
                <article class="bg-white rounded-2xl p-6 shadow-sm border border-[#123F3B]/10 flex flex-col justify-between">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-[#F7F5EF] text-[#123F3B]">{{ $store->city }}</span>
                            <div class="flex gap-1.5">
                                @if($store->home_delivery)
                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-[#16766D]/15 text-[#16766D]">Home Delivery</span>
                                @endif
                                @if($store->is_demo)
                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-[#C5A66A]/20 text-[#123F3B]">Sample Data</span>
                                @endif
                            </div>
                        </div>

                        <h2 class="text-lg font-bold text-[#123F3B]">{{ $store->name }}</h2>

                        <div class="mt-3 space-y-2 text-xs text-[#263632]/80">
                            <p><strong class="text-[#123F3B]">Address:</strong> {{ $store->address }}</p>
                            <p><strong class="text-[#123F3B]">Timings:</strong> {{ $store->timings }}</p>
                        </div>

                        <div class="mt-4">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#16766D] block mb-1.5">Brands Stocked</span>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($store->brands_list as $brand)
                                    <span class="text-[11px] px-2.5 py-1 rounded-lg bg-[#F7F5EF] text-[#263632]">{{ $brand }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-[#123F3B]/10 flex items-center justify-between">
                        <span class="text-xs font-semibold text-[#123F3B]">{{ $store->phone }}</span>
                        <a href="tel:{{ $store->phone }}" class="px-4 py-2 rounded-xl bg-[#123F3B] text-white text-xs font-semibold hover:bg-[#16766D] transition-colors">
                            Call Store
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
