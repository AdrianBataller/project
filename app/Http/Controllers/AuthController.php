<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // show register form
    public function showRegister()
    {
        return view('auth.register');
    }

    // register: save user in session (no DB)
    public function register(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email',
            'password'=>'required|min:4',
            'role'=>'required|in:student,faculty,admin'
        ]);

        $users = $request->session()->get('users', []);

        // simple unique-email check
        foreach ($users as $u) {
            if ($u['email'] === $request->email) {
                return back()->withErrors(['email' => 'Email already registered.'])->withInput();
            }
        }

        $users[] = [
            'id' => uniqid('user_'),
            'name' => $request->name,
            'email' => $request->email,
            'password' => password_hash($request->password, PASSWORD_DEFAULT),
            'role' => $request->role
        ];

        $request->session()->put('users', $users);

        // auto-login
        $request->session()->put('user', [
            'email'=>$request->email,
            'name'=>$request->name,
            'role'=>$request->role
        ]);

        return redirect()->route('dashboard')->with('success','Registered and logged in.');
    }

    // show login
    public function showLogin()
    {
        return view('auth.login');
    }

    // login
    public function login(Request $request)
    {
        $request->validate(['email'=>'required|email','password'=>'required']);

        $users = $request->session()->get('users', []);
        foreach ($users as $u) {
            if ($u['email'] === $request->email && password_verify($request->password, $u['password'])) {
                // login
                $request->session()->put('user', [
                    'email'=>$u['email'],
                    'name'=>$u['name'],
                    'role'=>$u['role']
                ]);
                return redirect()->route('dashboard')->with('success','Logged in.');
            }
        }

        return back()->withErrors(['email'=>'Invalid credentials'])->withInput();
    }

    // logout
    public function logout(Request $request)
    {
        $request->session()->forget('user');
        return redirect()->route('home')->with('success','Logged out.');
    }
}
