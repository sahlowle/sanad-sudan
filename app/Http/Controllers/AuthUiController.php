<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class AuthUiController extends Controller
{
    public function login(): View
    {
        return view('auth.login');
    }
}
