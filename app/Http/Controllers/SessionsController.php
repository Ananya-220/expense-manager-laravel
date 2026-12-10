<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SessionsController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $user = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255']
        ]);

        if (!Auth::attempt($user)) {
            return back()
                ->withErrors(['password' => 'No match found. Try again!'])
                ->withInput();
        }

        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Logged In Successfully !');
    }

    public function update(Request $request)
    {
        // Profile Update

        if ($request->action == 'update') {

            $request->validate([
                'name' => ['required'],
                'email' => ['required' , 'email'],
                'contact_no' => ['nullable']
            ]);

            /** @var \App\Models\User $user */
            $user = Auth::user();

            $user->name = $request->name;
            $user->email = $request->email;
            $user->contact_no = $request->contact_no;

            $user->save();

            return back()->with('success', 'Profile Updated Successfully!');
        }

        // Password Reset

        if ($request->action == 'password') {

            $request->validate([
                'old_password' => ['required'],
                'new_password' => ['required' , 'min:8'] ,
                'confirm_password' => ['required' , 'same:new_password']
            ]);

            /** @var \App\Models\User $user */
            $user = Auth::user();

            // Check old password
            if (!Hash::check($request->old_password, $user->password)) {

                return back()->withErrors([
                    'old_password' => 'Old password is incorrect!'
                ]);
            }

            // Update password
            $user->password = Hash::make($request->new_password);

            $user->save();

            return back()->with('success', 'Password updated successfully.');
        }
    }

    public function show()
    {
        return view('profile-page');
    }

    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
