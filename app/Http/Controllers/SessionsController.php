<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionsController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $user = $request->validate([
            'email' => ['required' , 'string' , 'email' , 'max:255'] ,
            'password' => ['required' , 'string' , 'min:6' , 'max:255']
        ]);

        if(!Auth::attempt($user)) {
            return back()
                ->withErrors(['password' => 'No match found. Try again!'])
                ->withInput();
        }

        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success' , 'Logged In Successfully !');
    }

    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
