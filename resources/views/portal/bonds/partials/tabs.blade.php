<div class="flex flex-wrap gap-2 border-b border-slate-200">
    <a href="{{ route('bonds.approval') }}" class="-mb-px rounded-t-lg border px-4 py-3 text-sm font-bold transition {{ request()->routeIs('bonds.approval', 'bonds.approval.show') ? 'border-slate-200 border-b-white bg-white text-primary-800 shadow-sm' : 'border-transparent bg-slate-100/80 text-slate-600 hover:bg-white hover:text-primary-700' }}">
        {{ __('ui.bonds_approval') }}
    </a>
    <a href="{{ route('bonds.issued') }}" class="-mb-px rounded-t-lg border px-4 py-3 text-sm font-bold transition {{ request()->routeIs('bonds.issued') ? 'border-slate-200 border-b-white bg-white text-primary-800 shadow-sm' : 'border-transparent bg-slate-100/80 text-slate-600 hover:bg-white hover:text-primary-700' }}">
        {{ __('ui.bonds_issued') }}
    </a>
    <a href="{{ route('bonds.created') }}" class="-mb-px rounded-t-lg border px-4 py-3 text-sm font-bold transition {{ request()->routeIs('bonds.created') ? 'border-slate-200 border-b-white bg-white text-primary-800 shadow-sm' : 'border-transparent bg-slate-100/80 text-slate-600 hover:bg-white hover:text-primary-700' }}">
        {{ __('ui.bonds_created') }}
    </a>
</div>
