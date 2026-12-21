@props([
    'breadcrumbs' => [],
    'showBack' => true,
    'backUrl' => null,
    'backWireClick' => null,
    'dashboardUrl' => null,
    'dashboardWireClick' => null,
    'showDashboard' => true,
])

@php
    $resolvedDashboardUrl = $dashboardUrl ?? \App\Support\PortalNavigation::dashboardUrlFor(auth()->user());
    $resolvedBackUrl = $backUrl ?? \App\Support\PortalNavigation::safeBackUrl(auth()->user());
@endphp

<nav aria-label="Breadcrumb and portal navigation" class="no-print flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white/90 border border-[#123F3B]/10 rounded-2xl px-4 py-2.5 shadow-xs">
    <div class="flex flex-wrap items-center gap-2">
        @if($showBack)
            @if($backWireClick)
                <button type="button" wire:click="{{ $backWireClick }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#F7F5EF] hover:bg-[#123F3B] text-[#123F3B] hover:text-white text-xs font-semibold transition-colors cursor-pointer min-h-[36px]">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    <span>Back</span>
                </button>
            @else
                <a href="{{ $resolvedBackUrl }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#F7F5EF] hover:bg-[#123F3B] text-[#123F3B] hover:text-white text-xs font-semibold transition-colors min-h-[36px]">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    <span>Back</span>
                </a>
            @endif
        @endif

        @if($showDashboard && auth()->check())
            @if($dashboardWireClick)
                <button type="button" wire:click="{{ $dashboardWireClick }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-[#123F3B]/15 hover:border-[#16766D] text-[#123F3B] text-xs font-semibold transition-colors cursor-pointer min-h-[36px]">
                    <svg class="w-3.5 h-3.5 shrink-0 text-[#16766D]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard</span>
                </button>
            @else
                <a href="{{ $resolvedDashboardUrl }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-[#123F3B]/15 hover:border-[#16766D] text-[#123F3B] text-xs font-semibold transition-colors min-h-[36px]">
                    <svg class="w-3.5 h-3.5 shrink-0 text-[#16766D]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>Dashboard</span>
                </a>
            @endif
        @endif
    </div>

    @if(!empty($breadcrumbs))
        <ol class="flex flex-wrap items-center gap-1.5 text-xs text-[#263632]/70">
            @foreach($breadcrumbs as $idx => $crumb)
                @if($idx > 0)
                    <li aria-hidden="true" class="text-[#263632]/40">&rsaquo;</li>
                @endif
                @php($isLast = $idx === count($breadcrumbs) - 1)
                <li>
                    @if(!$isLast && !empty($crumb['wireClick']))
                        <button type="button" wire:click="{{ $crumb['wireClick'] }}" class="hover:text-[#123F3B] underline-offset-2 hover:underline cursor-pointer">
                            {{ $crumb['label'] }}
                        </button>
                    @elseif(!$isLast && !empty($crumb['url']))
                        <a href="{{ $crumb['url'] }}" class="hover:text-[#123F3B] underline-offset-2 hover:underline">
                            {{ $crumb['label'] }}
                        </a>
                    @else
                        <span class="{{ $isLast ? 'font-bold text-[#123F3B]' : '' }}">{{ $crumb['label'] }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    @endif
</nav>
