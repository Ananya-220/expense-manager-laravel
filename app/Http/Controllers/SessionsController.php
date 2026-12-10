<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ProfileRequest;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SessionsController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request)
    {
        $user = $request->validated();

        if (!Auth::attempt($user)) {
            return back()
                ->withErrors(['password' => 'No match found. Try again!'])
                ->withInput();
        }

        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Logged In Successfully !');
    }

    public function update(ProfileRequest $request)
    {
        $validated = $request->validated();


        if ($request->action == 'update') {

            /** @var \App\Models\User $user */
            $user = Auth::user();

            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->contact_no = $validated['contact_no'] ?? null;

            $user->save();

            return back()->with('success', 'Profile Updated Successfully!');
        }


        if ($request->action == 'password') {

            /** @var \App\Models\User $user */
            $user = Auth::user();


            if (!Hash::check($validated['old_password'], $user->password)) {

                return back()->withErrors([
                    'old_password' => 'Old password is incorrect!'
                ]);
            }


            $user->password = Hash::make($validated['new_password']);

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
