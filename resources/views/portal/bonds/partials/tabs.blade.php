<div class="flex flex-wrap gap-2 rounded-lg border border-slate-200 bg-white p-1 shadow-sm shadow-slate-200/70">
    <a href="{{ route('bonds.approval') }}" class="rounded-md px-4 py-2.5 text-sm font-black transition {{ request()->routeIs('bonds.approval', 'bonds.approval.show') ? 'bg-primary-700 text-white shadow-sm shadow-primary-900/20' : 'text-slate-600 hover:bg-slate-50 hover:text-primary-800' }}">
        {{ __('ui.bonds_approval') }}
    </a>
    <a href="{{ route('bonds.issued') }}" class="rounded-md px-4 py-2.5 text-sm font-black transition {{ request()->routeIs('bonds.issued') ? 'bg-primary-700 text-white shadow-sm shadow-primary-900/20' : 'text-slate-600 hover:bg-slate-50 hover:text-primary-800' }}">
        {{ __('ui.bonds_issued') }}
    </a>
    <a href="{{ route('bonds.created') }}" class="rounded-md px-4 py-2.5 text-sm font-black transition {{ request()->routeIs('bonds.created') ? 'bg-primary-700 text-white shadow-sm shadow-primary-900/20' : 'text-slate-600 hover:bg-slate-50 hover:text-primary-800' }}">
        {{ __('ui.bonds_created') }}
    </a>
</div>
