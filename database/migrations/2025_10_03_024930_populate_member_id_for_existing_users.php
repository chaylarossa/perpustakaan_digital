<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\User;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Generate member_id for all users who are members but don't have member_id yet
        $users = User::where('role', 'member')
            ->whereNull('member_id')
            ->get();

        foreach ($users as $user) {
            $user->member_id = 'MEM' . str_pad($user->id, 6, '0', STR_PAD_LEFT);
            $user->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Optional: remove generated member_ids if needed
    }
};
