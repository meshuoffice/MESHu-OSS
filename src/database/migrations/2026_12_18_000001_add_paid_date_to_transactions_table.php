<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->date('paid_date')->nullable()->after('delivery_date');
            $table->foreignId('paid_by_user_id')
                ->nullable()
                ->after('paid_date')
                ->constrained('users')
                ->nullOnDelete();

            $table->index(['status', 'paid_date'], 'idx_transactions_status_paid_date');
        });

        DB::statement("COMMENT ON COLUMN transactions.paid_date IS '入金日（NULL: 未入金/未払金, 日付あり: 入金済/支払済。売手のみ登録・更新可能）'");
        DB::statement("COMMENT ON COLUMN transactions.paid_by_user_id IS '入金日を登録・更新した売手ユーザーID'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex('idx_transactions_status_paid_date');
            $table->dropForeign(['paid_by_user_id']);
            $table->dropColumn(['paid_date', 'paid_by_user_id']);
        });
    }
};
