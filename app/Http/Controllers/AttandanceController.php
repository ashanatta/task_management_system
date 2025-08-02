<?php

namespace App\Http\Controllers;

use App\Models\Attancance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttandanceController extends Controller
{
    public function sheet()
    {
        $attendances = Attancance::with('user')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();
        return view('employee.Attandance.attandancesheet', compact('attendances'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'status' => 'required|in:P,L,A',
        ]);

        Attancance::create([
            'user_id' => Auth::id(),
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Attendance marked successfully.');
    }

    public function recoard()
    {
        $attendances = Attancance::with('user')
            ->latest()->get();

        return view('admin.Attandance.index', compact('attendances'));
    }
}
