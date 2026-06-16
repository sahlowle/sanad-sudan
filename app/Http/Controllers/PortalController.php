<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PortalController extends Controller
{
    public function dashboard(): View
    {
        $user = auth()->user();

        $ownedBonds = $user->ownedBonds();

        $openBonds = (clone $ownedBonds)->whereIn('status', ['draft', 'pending_approval', 'approved', 'needs_response']);
        $paidBonds = (clone $ownedBonds)->where('status', 'paid');

        return view('portal.dashboard', [
            'user' => $user,
            'stats' => [
                'open_bonds' => (clone $openBonds)->count(),
                'paid_bonds' => (clone $paidBonds)->count(),
                'open_value' => (float) (clone $openBonds)->sum('value'),
                'paid_value' => (float) (clone $paidBonds)->sum('value'),
            ],
            'chart' => [
                'draft' => (clone $ownedBonds)->where('status', 'draft')->count(),
                'pending_approval' => (clone $ownedBonds)->where('status', 'pending_approval')->count(),
                'approved' => (clone $ownedBonds)->where('status', 'approved')->count(),
                'needs_response' => (clone $ownedBonds)->where('status', 'needs_response')->count(),
                'paid' => (clone $ownedBonds)->where('status', 'paid')->count(),
            ],
        ]);
    }

    public function finance(): View
    {
        $user = auth()->user();
        $issuedBonds = $user->issuedBonds();
        $payableBonds = (clone $issuedBonds)->whereIn('status', ['approved', 'needs_response']);

        return view('portal.finance', [
            'total' => (float) (clone $issuedBonds)->sum('value'),
            'deserved' => (float) (clone $payableBonds)->sum('value'),
            'lastActivity' => (clone $issuedBonds)->latest('updated_at')->first()?->updated_at,
        ]);
    }

    public function profile(): View
    {
        return view('portal.profile', [
            'user' => auth()->user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'national_id' => ['required', 'string', 'max:30', Rule::unique('users', 'national_id')->ignore($user->id)],
            'address' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $user->update($validated);

        return back()->with('status', __('ui.profile_saved'));
    }

    public function legalSupport(): View
    {
        $user = auth()->user();

        return view('portal.legal-support', [
            'legalCases' => $user->legalCases()->with('bond')->latest()->get(),
            'statusCounts' => $user->legalCases()
                ->selectRaw('status, count(*) as aggregate')
                ->groupBy('status')
                ->pluck('aggregate', 'status'),
        ]);
    }

    public function contracts(): View
    {
        $user = auth()->user();

        return view('portal.contracts', [
            'contracts' => $user->contracts()->latest()->get(),
        ]);
    }
}
