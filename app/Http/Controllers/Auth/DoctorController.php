<?php

namespace App\Http\Controllers\Auth;
use App\Http\Requests\Auth\DoctorLoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorController extends Controller
{
    public function store(DoctorLoginRequest $request): RedirectResponse
    {
        if(  $request->authenticate()){
            $request->session()->regenerate();
            return redirect()->intended(RouteServiceProvider::Doctor);
        }

        return redirect()->back()->withErrors(['name'=>(trans('Dasboard/auth.failed'))]);

    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('doctor')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
