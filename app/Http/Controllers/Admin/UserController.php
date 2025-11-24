<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\BusinessProfile;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin');
    }

    public function index(Request $request)
    {
        $query = User::with('businessProfile');

        if ($request->has('role')) {
            $query->where('role', $request->role);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->latest()->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load('businessProfile');
        return view('admin.users.show', compact('user'));
    }

    public function verifyBusiness(User $user, Request $request)
    {
        $request->validate([
            'verification_status' => 'required|in:verified,rejected',
            'verification_notes' => 'nullable|string',
        ]);

        $user->businessProfile->update([
            'verification_status' => $request->verification_status,
            'verification_notes' => $request->verification_notes,
        ]);

        if ($request->verification_status === 'verified') {
            $user->update(['status' => 'active']);
        }

        return back()->with('success', 'Business verification updated!');
    }

    public function updateStatus(User $user, Request $request)
    {
        $request->validate([
            'status' => 'required|in:active,inactive,pending_verification',
        ]);

        $user->update(['status' => $request->status]);

        return back()->with('success', 'User status updated!');
    }
}



