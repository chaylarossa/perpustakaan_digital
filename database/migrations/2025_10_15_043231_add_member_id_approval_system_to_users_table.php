<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('member_id_requested')->default(false)->after('member_id');
            $table->boolean('member_id_approved')->default(false)->after('member_id_requested');
            $table->timestamp('member_id_requested_at')->nullable()->after('member_id_approved');
            $table->timestamp('member_id_approved_at')->nullable()->after('member_id_requested_at');
            $table->integer('late_return_count')->default(0)->after('member_id_approved_at');
            $table->boolean('high_penalty_agreement')->default(false)->after('late_return_count');
            $table->decimal('current_penalty_rate', 10, 2)->default(1000)->after('high_penalty_agreement');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'member_id_requested',
                'member_id_approved',
                'member_id_requested_at',
                'member_id_approved_at',
                'late_return_count',
                'high_penalty_agreement',
                'current_penalty_rate'
            ]);
        });
    }
};
