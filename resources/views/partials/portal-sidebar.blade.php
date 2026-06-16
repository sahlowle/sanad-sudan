@php
    $navItems = [
        ['route' => 'dashboard', 'label' => __('ui.dashboard'), 'icon' => 'D', 'active' => request()->routeIs('dashboard')],
        ['route' => 'bonds.approval', 'label' => __('ui.bonds'), 'icon' => 'B', 'active' => request()->routeIs('bonds.*') && !request()->routeIs('bonds.create.*')],
        ['route' => 'finance', 'label' => __('ui.finance'), 'icon' => 'F', 'active' => request()->routeIs('finance')],
        ['route' => 'profile', 'label' => __('ui.profile'), 'icon' => 'P', 'active' => request()->routeIs('profile')],
    ];
@endphp

<aside
    class="border-slate-200 bg-white/95 shadow-sm shadow-slate-200/60 backdrop-blur lg:sticky lg:top-0 lg:h-screen lg:w-72 lg:border-e">
    <div class="flex h-full flex-col">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-5">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <span
                    class="grid size-12 place-items-center rounded-lg bg-primary-700 text-lg font-black text-white shadow-sm shadow-primary-900/20">س</span>
                <span>
                    <span class="block text-lg font-black text-slate-950">{{ __('ui.app_name') }}</span>
                    <span class="block text-xs font-semibold text-primary-700">{{ __('ui.app_caption') }}</span>
                </span>
            </a>
        </div>

        <nav class="flex gap-2 overflow-x-auto px-4 py-4 lg:flex-1 lg:flex-col lg:overflow-visible">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                    class="group flex min-w-max items-center gap-3 rounded-lg px-3 py-3 text-sm font-bold transition {{ $item['active'] ? 'bg-primary-50 text-primary-800 ring-1 ring-primary-200' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-950' }}">
                    <span
                        class="grid size-9 place-items-center rounded-md text-xs font-black transition {{ $item['active'] ? 'bg-primary-700 text-white shadow-sm shadow-primary-900/20' : 'bg-slate-100 text-slate-500 group-hover:bg-white group-hover:text-primary-700 group-hover:ring-1 group-hover:ring-slate-200' }}">{{ $item['icon'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="border-t border-slate-100 p-4">
            <a href="{{ route('bonds.create.type') }}" class="portal-btn-primary w-full">
                <span class="text-lg leading-none">+</span>
                <span>{{ __('ui.create_bond') }}</span>
            </a>

            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button class="portal-btn-danger w-full">
                    {{ __('ui.logout') }}
                </button>
            </form>
        </div>
    </div>
</aside>
