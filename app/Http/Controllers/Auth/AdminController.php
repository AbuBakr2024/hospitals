<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\AdminLoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function store(AdminLoginRequest $request): RedirectResponse
    {
        if(  $request->authenticate()){
            $request->session()->regenerate();
            return redirect()->intended(RouteServiceProvider::Admin);
        }

        return redirect()->back()->withErrors(['name'=>(trans('Dasboard/auth.failed'))]);

    }
   
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('admins')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
