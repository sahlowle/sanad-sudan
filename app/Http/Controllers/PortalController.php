<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PortalController extends Controller
{
    public function dashboard(): View
    {
        return view('portal.dashboard');
    }

    public function bondsApproval(): View
    {
        return view('portal.bonds.approval');
    }

    public function bondsIssued(): View
    {
        return view('portal.bonds.issued');
    }

    public function finance(): View
    {
        return view('portal.finance');
    }

    public function profile(): View
    {
        return view('portal.profile');
    }

    public function legalSupport(): View
    {
        return view('portal.legal-support');
    }

    public function contracts(): View
    {
        return view('portal.contracts');
    }

    public function createBondType(): View
    {
        return view('portal.bonds.create.type');
    }

    public function createBondDetails(): View
    {
        return view('portal.bonds.create.details');
    }

    public function createBondIssuer(): View
    {
        return view('portal.bonds.create.issuer');
    }

    public function createBondVerification(): View
    {
        return view('portal.bonds.create.verification');
    }

    public function createBondReview(): View
    {
        return view('portal.bonds.create.review');
    }
}
