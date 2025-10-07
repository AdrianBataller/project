<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RequestController extends Controller
{
    // list user requests (or all for admin via admin routes)
    public function index(Request $request)
    {
        $user = $request->session()->get('user');
        if (!$user) return redirect()->route('login.form')->with('error','Please login');

        $all = $request->session()->get('campus_requests', []);
        if ($user['role'] === 'admin' || $user['role'] === 'faculty') {
            $requests = $all; // can view all
        } else {
            // student: only own
            $requests = array_values(array_filter($all, fn($r)=> $r['owner_email']===$user['email']));
        }

        return view('requests.index', compact('user','requests'));
    }

    public function create(Request $request)
    {
        $user = $request->session()->get('user');
        if (!$user) return redirect()->route('login.form')->with('error','Please login');

        return view('requests.create', compact('user'));
    }

    public function store(Request $request)
    {
        $user = $request->session()->get('user');
        if (!$user) return redirect()->route('login.form')->with('error','Please login');

        $request->validate([
            'title'=>'required|string|max:255',
            'description'=>'required|string'
        ]);

        $all = $request->session()->get('campus_requests', []);

        $new = [
            'id' => uniqid('req_'),
            'title' => $request->title,
            'description' => $request->description,
            'status' => 'Pending',
            'owner_email' => $user['email'],
            'owner_name' => $user['name'],
            'created_at' => now()->toDateTimeString(),
            'notes' => ''
        ];

        $all[] = $new;
        $request->session()->put('campus_requests', $all);

        return redirect()->route('requests.index')->with('success','Request submitted.');
    }

    public function show(Request $request, $id)
    {
        $user = $request->session()->get('user');
        if (!$user) return redirect()->route('login.form')->with('error','Please login');

        $all = $request->session()->get('campus_requests', []);
        $r = collect($all)->firstWhere('id',$id);
        if (!$r) return redirect()->back()->with('error','Request not found.');

        return view('requests.show', compact('user','r'));
    }

    public function destroy(Request $request, $id)
    {
        $user = $request->session()->get('user');
        if (!$user) return redirect()->route('login.form')->with('error','Please login');

        $all = $request->session()->get('campus_requests', []);
        // only owner or admin can delete
        $filtered = array_filter($all, function($item) use ($id, $user) {
            if ($item['id'] !== $id) return true;
            // if id matches, allow deletion only if owner or admin
            return !($item['id'] === $id && ($user['role']==='admin' || $item['owner_email']===$user['email']));
        });

        $request->session()->put('campus_requests', $filtered);

        return redirect()->route('requests.index')->with('success','Request deleted (if permitted).');
    }
}
