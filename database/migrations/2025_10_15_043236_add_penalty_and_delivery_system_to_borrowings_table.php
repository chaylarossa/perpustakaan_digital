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
        Schema::table('borrowings', function (Blueprint $table) {
            $table->boolean('penalty_agreement_accepted')->default(false)->after('status');
            $table->decimal('penalty_rate', 10, 2)->default(1000)->after('penalty_agreement_accepted');
            $table->boolean('notification_sent')->default(false)->after('penalty_rate');
            $table->timestamp('notification_sent_at')->nullable()->after('notification_sent');
            $table->boolean('delivery_method_chosen')->default(false)->after('notification_sent_at');
            $table->string('pickup_method')->nullable()->after('delivery_method_chosen'); // 'self_pickup' or 'delivery'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropColumn([
                'penalty_agreement_accepted',
                'penalty_rate',
                'notification_sent',
                'notification_sent_at',
                'delivery_method_chosen',
                'pickup_method'
            ]);
        });
    }
};
