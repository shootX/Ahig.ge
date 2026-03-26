<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\RegisterOrganization;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterUserRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterUserRequest $request, RegisterOrganization $registerOrganization): RedirectResponse
    {
        $validated = $request->validated();
        $result = $registerOrganization->execute($validated);

        Auth::login($result['user']);
        $request->session()->regenerate();

        return redirect()->route('register.thank-you');
    }

    public function thankYou(): View
    {
        return view('auth.register-thank-you');
    }
}
