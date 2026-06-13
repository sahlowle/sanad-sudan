@php
    $navItems = [
        ['route' => 'dashboard', 'label' => __('ui.dashboard'), 'icon' => '⌂', 'active' => request()->routeIs('dashboard')],
        ['route' => 'bonds.approval', 'label' => __('ui.bonds'), 'icon' => '▤', 'active' => request()->routeIs('bonds.*') && ! request()->routeIs('bonds.create.*')],
        ['route' => 'finance', 'label' => __('ui.finance'), 'icon' => '◌', 'active' => request()->routeIs('finance')],
        ['route' => 'profile', 'label' => __('ui.profile'), 'icon' => '◇', 'active' => request()->routeIs('profile')],
        ['route' => 'legal-support', 'label' => __('ui.legal_support'), 'icon' => '§', 'active' => request()->routeIs('legal-support')],
        ['route' => 'contracts', 'label' => __('ui.contracts'), 'icon' => '□', 'active' => request()->routeIs('contracts')],
    ];
@endphp

<aside class="border-slate-200 bg-white lg:w-72 lg:border-e">
    <div class="flex h-full flex-col">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-5">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <span class="grid size-12 place-items-center rounded-md bg-primary-700 text-lg font-black text-white shadow-sm">س</span>
                <span>
                    <span class="block text-lg font-black text-primary-800">{{ __('ui.app_name') }}</span>
                    <span class="block text-xs font-medium text-amber-700">{{ __('ui.app_caption') }}</span>
                </span>
            </a>
        </div>

        <nav class="flex gap-2 overflow-x-auto px-4 py-4 lg:flex-1 lg:flex-col lg:overflow-visible">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}" class="flex min-w-max items-center gap-3 rounded-md px-4 py-3 text-sm font-semibold transition {{ $item['active'] ? 'bg-primary-50 text-primary-800 ring-1 ring-primary-200' : 'text-slate-700 hover:bg-slate-100 hover:text-primary-800' }}">
                    <span class="grid size-7 place-items-center rounded-md {{ $item['active'] ? 'bg-primary-700 text-white' : 'bg-slate-100 text-slate-500' }}">{{ $item['icon'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="border-t border-slate-100 p-4">
            <a href="{{ route('bonds.create.type') }}" class="flex items-center justify-center gap-2 rounded-md bg-primary-700 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-primary-800">
                <span class="text-lg leading-none">+</span>
                <span>{{ __('ui.create_bond') }}</span>
            </a>
        </div>
    </div>
</aside>
