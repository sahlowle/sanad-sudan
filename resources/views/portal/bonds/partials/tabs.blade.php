<div class="flex flex-wrap gap-2 border-b border-slate-200">
    <a href="{{ route('bonds.approval') }}" class="-mb-px rounded-t-md border border-slate-200 px-4 py-3 text-sm font-bold transition {{ request()->routeIs('bonds.approval') ? 'border-b-white bg-white text-primary-800' : 'bg-slate-100 text-slate-600 hover:text-primary-700' }}">
        {{ __('ui.bonds_approval') }}
    </a>
    <a href="{{ route('bonds.issued') }}" class="-mb-px rounded-t-md border border-slate-200 px-4 py-3 text-sm font-bold transition {{ request()->routeIs('bonds.issued') ? 'border-b-white bg-white text-primary-800' : 'bg-slate-100 text-slate-600 hover:text-primary-700' }}">
        {{ __('ui.bonds_issued') }}
    </a>
    <a href="{{ route('bonds.approval') }}" class="-mb-px rounded-t-md border border-slate-200 bg-slate-100 px-4 py-3 text-sm font-bold text-slate-600 transition hover:text-primary-700">
        {{ __('ui.bonds_created') }}
    </a>
</div>
