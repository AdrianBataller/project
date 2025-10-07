<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    // show requests for admin review
    public function requests(Request $request)
    {
        $user = $request->session()->get('user');
        if (!$user || $user['role']!=='admin') return redirect()->route('dashboard')->with('error','Admin only.');

        $requests = $request->session()->get('campus_requests', []);
        return view('admin.requests', compact('requests','user'));
    }

    // update status (approve/reject/in-progress)
    public function updateRequestStatus(Request $request, $id)
    {
        $user = $request->session()->get('user');
        if (!$user || $user['role']!=='admin') return redirect()->route('dashboard')->with('error','Admin only.');

        $status = $request->status ?? 'Pending';
        $note = $request->note ?? '';

        $all = $request->session()->get('campus_requests', []);

        foreach ($all as &$r) {
            if ($r['id'] === $id) {
                $r['status'] = $status;
                $r['notes'] = $note;
                break;
            }
        }

        $request->session()->put('campus_requests', $all);
        return redirect()->route('admin.requests')->with('success','Request updated.');
    }

    // announcements
    public function indexAnnouncements(Request $request)
    {
        $user = $request->session()->get('user');
        if (!$user || $user['role']!=='admin') return redirect()->route('dashboard')->with('error','Admin only.');

        $ann = $request->session()->get('announcements', []);
        return view('admin.announcements', compact('ann','user'));
    }

    public function storeAnnouncement(Request $request)
    {
        $user = $request->session()->get('user');
        if (!$user || $user['role']!=='admin') return redirect()->route('dashboard')->with('error','Admin only.');

        $request->validate(['title'=>'required','body'=>'required']);

        $ann = $request->session()->get('announcements', []);
        $ann[] = [
            'id'=>uniqid('ann_'),
            'title'=>$request->title,
            'body'=>$request->body,
            'posted_by'=>$user['name'],
            'created_at'=>now()->toDateTimeString()
        ];
        $request->session()->put('announcements',$ann);

        return redirect()->route('admin.announcements')->with('success','Announcement posted.');
    }
}
