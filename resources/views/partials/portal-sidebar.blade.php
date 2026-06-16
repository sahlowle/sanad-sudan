@php
    $navItems = [
        ['route' => 'dashboard', 'label' => __('ui.dashboard'), 'active' => request()->routeIs('dashboard'), 'icon' => 'M3 13h8V3H3v10Zm0 8h8v-6H3v6Zm10 0h8V11h-8v10Zm0-18v6h8V3h-8Z'],
        ['route' => 'bonds.approval', 'label' => __('ui.bonds'), 'active' => request()->routeIs('bonds.*') && ! request()->routeIs('bonds.create.*'), 'icon' => 'M6 3h9l5 5v13H6V3Zm8 1.5V9h4.5M9 13h6M9 17h6'],
        ['route' => 'finance', 'label' => __('ui.finance'), 'active' => request()->routeIs('finance'), 'icon' => 'M4 7h16M6 11h12M8 15h8M10 19h4'],
        ['route' => 'profile', 'label' => __('ui.profile'), 'active' => request()->routeIs('profile'), 'icon' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 9a7 7 0 0 1 14 0'],
    ];
@endphp

<aside class="border-slate-200/80 bg-white/95 shadow-sm shadow-slate-200/70 backdrop-blur-xl lg:sticky lg:top-0 lg:h-screen lg:w-72 lg:border-e">
    <div class="flex h-full flex-col">
        <div class="border-b border-slate-100 px-5 py-5">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <span class="grid size-12 place-items-center rounded-lg bg-primary-700 text-lg font-black text-white shadow-sm shadow-primary-900/25">S</span>
                <span class="min-w-0">
                    <span class="block truncate text-lg font-black text-slate-950">{{ __('ui.app_name') }}</span>
                    <span class="block truncate text-xs font-bold text-primary-700">{{ __('ui.app_caption') }}</span>
                </span>
            </a>
        </div>

        <nav class="flex gap-2 overflow-x-auto px-4 py-4 lg:flex-1 lg:flex-col lg:overflow-visible">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}" class="group flex min-w-max items-center gap-3 rounded-lg px-3 py-3 text-sm font-black transition {{ $item['active'] ? 'bg-primary-50 text-primary-800 ring-1 ring-primary-200' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-950' }}">
                    <span class="grid size-9 place-items-center rounded-lg transition {{ $item['active'] ? 'bg-primary-700 text-white shadow-sm shadow-primary-900/20' : 'bg-slate-100 text-slate-500 group-hover:bg-white group-hover:text-primary-700 group-hover:ring-1 group-hover:ring-slate-200' }}">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="{{ $item['icon'] }}" />
                        </svg>
                    </span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="border-t border-slate-100 p-4">
            <a href="{{ route('bonds.create.type') }}" class="portal-btn-primary w-full">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                <span>{{ __('ui.create_bond') }}</span>
            </a>

            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button class="portal-btn-danger w-full">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M10 17l5-5-5-5M15 12H3M21 3v18" />
                    </svg>
                    {{ __('ui.logout') }}
                </button>
            </form>
        </div>
    </div>
</aside>
