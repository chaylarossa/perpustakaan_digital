<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberIdRequestController extends Controller
{
    /**
     * Display member ID request form
     */
    public function index()
    {
        $user = Auth::user();
        
        return view('member.request-id', compact('user'));
    }

    /**
     * Submit member ID request
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // Check if already requested or approved
        if ($user->member_id_requested) {
            return redirect()->back()->with('error', 'Anda sudah mengajukan permintaan Member ID.');
        }

        if ($user->member_id_approved) {
            return redirect()->back()->with('error', 'Member ID Anda sudah disetujui.');
        }

        // Update user
        $user->update([
            'member_id_requested' => true,
            'member_id_requested_at' => now(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Permintaan Member ID berhasil diajukan. Menunggu persetujuan admin.');
    }

    /**
     * Admin view all member ID requests
     */
    public function adminIndex()
    {
        $requests = User::where('member_id_requested', true)
            ->where('member_id_approved', false)
            ->orderBy('member_id_requested_at', 'desc')
            ->get();

        return view('admin.member-id-requests', compact('requests'));
    }

    /**
     * Admin approve member ID request
     */
    public function approve($id)
    {
        $user = User::findOrFail($id);

        if (!$user->member_id_requested) {
            return redirect()->back()->with('error', 'User belum mengajukan permintaan Member ID.');
        }

        if ($user->member_id_approved) {
            return redirect()->back()->with('error', 'Member ID sudah disetujui sebelumnya.');
        }

        // Generate member ID if not exists
        if (!$user->member_id) {
            $user->member_id = 'MEM' . str_pad($user->id, 6, '0', STR_PAD_LEFT);
        }

        // Approve request
        $user->update([
            'member_id_approved' => true,
            'member_id_approved_at' => now(),
            'current_penalty_rate' => 1000, // Default penalty rate
        ]);

        return redirect()->back()->with('success', 'Member ID untuk ' . $user->name . ' telah disetujui.');
    }

    /**
     * Admin reject member ID request
     */
    public function reject($id)
    {
        $user = User::findOrFail($id);

        if (!$user->member_id_requested) {
            return redirect()->back()->with('error', 'User belum mengajukan permintaan Member ID.');
        }

        // Reset request
        $user->update([
            'member_id_requested' => false,
            'member_id_requested_at' => null,
        ]);

        return redirect()->back()->with('success', 'Permintaan Member ID untuk ' . $user->name . ' telah ditolak.');
    }
}
