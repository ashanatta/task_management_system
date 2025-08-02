<?php

namespace App\Http\Controllers;

use App\Events\LeaveEvent;
use App\Models\Leave;
use App\Models\User;
use App\Notifications\LeaveApplied;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
    public function leave()
    {
        $leaves = Leave::get();
        return view('employee.Leave.leaveform', compact('leaves'));
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'title'       => 'required|string',
        'start_date'  => 'required|date',
        'end_date'    => 'required|date|after_or_equal:start_date',
        'description' => 'required|string',
        'status'      => 'required|in:Pending,Approved,Rejected',
        'user_id'     => 'required|exists:users,id',
    ]);

    // 1) Create the Leave and capture it in a variable
    $leave = Leave::create($data);

    // 2) Find your admin user(s)
    $admins = User::where('role', 'admin')->get();

    // 3) Notify each admin, passing in the Leave instance
    foreach ($admins as $admin) {
        $admin->notify(new LeaveApplied($leave, [
        'title' => $data['title'],
        'title' => $data['user_id'],
        'start_date' => $data['start_date'],
        'end_date'   => $data['end_date'],
    ]));
    }

    return redirect()->route('employee.dashboard');
}


    public function leaverecoard()
    {
        $leaves = Leave::with('user')->get();
        return view('admin.Leave.leaveSheet', compact('leaves'));
    }

    public function leaveShow(Leave $leave)
    {
        return view('admin.Leave.show', compact('leave'));
    }

        public function approve(Leave $leave)
    {
        event(new LeaveEvent($leave, 'Approved'));
        return back()->with('success', 'Leave approved.');
    }

    public function reject(Leave $leave)
    {
        event(new LeaveEvent($leave, 'Rejected'));
        return back()->with('success', 'Leave rejected.');
    }



}
