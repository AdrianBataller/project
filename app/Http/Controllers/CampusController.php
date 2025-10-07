<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CampusController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    // dashboard shows different view depending on role
    public function dashboard(Request $request)
    {
        $user = $request->session()->get('user');
        if (!$user) return redirect()->route('login.form')->with('error','Please login');

        // get session data
        $requests = $request->session()->get('campus_requests', []);
        $announcements = $request->session()->get('announcements', []);

        return view('pages.dashboard', compact('user','requests','announcements'));
    }

    public function announcements(Request $request)
    {
        $announcements = $request->session()->get('announcements', []);
        return view('pages.announcements', compact('announcements'));
    }
}
