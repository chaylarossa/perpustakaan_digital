<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Notification;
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

        // Create notification for ALL admins
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'type' => 'member_id_request',
                'title' => 'Permintaan Member ID Baru',
                'message' => $user->name . ' mengajukan permintaan Member ID. Email: ' . $user->email,
            ]);
        }

        return redirect()->route('dashboard')->with('success', 'Permintaan Member ID berhasil diajukan. Menunggu persetujuan admin.');
    }

    /**
     * Admin view all member ID requests (as notifications)
     */
    public function adminIndex()
    {
        // Get all pending member ID request notifications for the current admin
        $notifications = Notification::where('user_id', auth()->id())
            ->where('type', 'member_id_request')
            ->where('is_read', false)
            ->orderBy('created_at', 'desc')
            ->with('user') // We'll need to add this relation
            ->get();

        // Also get the actual users who requested
        $requests = User::where('member_id_requested', true)
            ->where('member_id_approved', false)
            ->orderBy('member_id_requested_at', 'desc')
            ->get();

        return view('admin.member-id-requests', compact('notifications', 'requests'));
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

        // Send notification to the member
        Notification::create([
            'user_id' => $user->id,
            'type' => 'member_id_approved',
            'title' => 'Member ID Disetujui',
            'message' => 'Selamat! Permintaan Member ID Anda telah disetujui. Member ID Anda: ' . $user->member_id . '. Anda sekarang dapat mengajukan peminjaman buku.',
        ]);

        // Mark admin's notification as read
        Notification::where('type', 'member_id_request')
            ->where('message', 'LIKE', '%' . $user->email . '%')
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now()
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

        // Send notification to the member
        Notification::create([
            'user_id' => $user->id,
            'type' => 'member_id_rejected',
            'title' => 'Member ID Ditolak',
            'message' => 'Maaf, permintaan Member ID Anda telah ditolak oleh admin. Silakan hubungi admin untuk informasi lebih lanjut atau ajukan ulang.',
        ]);

        // Reset request
        $user->update([
            'member_id_requested' => false,
            'member_id_requested_at' => null,
        ]);

        // Mark admin's notification as read
        Notification::where('type', 'member_id_request')
            ->where('message', 'LIKE', '%' . $user->email . '%')
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);

        return redirect()->back()->with('success', 'Permintaan Member ID untuk ' . $user->name . ' telah ditolak.');
    }
}
