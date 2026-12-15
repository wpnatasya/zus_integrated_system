<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->index('transaction_date', 'idx_transactions_date');
            $table->index(
                ['user_id', 'transaction_date'],
                'idx_transactions_user_date'
            );
        });

        Schema::table('points_history', function (Blueprint $table) {
            $table->index(
                ['user_id', 'transaction_date'],
                'idx_points_user_date'
            );
        });

        Schema::table('maintenance_requests', function (Blueprint $table) {
            $table->index(
                ['user_id', 'outlet_id', 'submitted_at'],
                'idx_maintenance_user_outlet_date'
            );

            $table->index(
                ['status', 'priority'],
                'idx_maintenance_status_priority'
            );

            $table->index(
                'submitted_at',
                'idx_maintenance_submitted_date'
            );
        });

        Schema::table('user_challenges', function (Blueprint $table) {
            $table->index(
                ['user_id', 'status'],
                'idx_user_challenges_status'
            );
        });

        Schema::table('challenges', function (Blueprint $table) {
            $table->index(
                ['is_active', 'start_date', 'end_date'],
                'idx_challenges_active_dates'
            );
        });

        Schema::table('products', function (Blueprint $table) {
            $table->index(
                ['category', 'is_available'],
                'idx_products_category_available'
            );
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('role', 'idx_users_role');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex('idx_transactions_date');
            $table->dropIndex('idx_transactions_user_date');
        });

        Schema::table('points_history', function (Blueprint $table) {
            $table->dropIndex('idx_points_user_date');
        });

        Schema::table('maintenance_requests', function (Blueprint $table) {
            $table->dropIndex('idx_maintenance_user_outlet_date');
            $table->dropIndex('idx_maintenance_status_priority');
            $table->dropIndex('idx_maintenance_submitted_date');
        });

        Schema::table('user_challenges', function (Blueprint $table) {
            $table->dropIndex('idx_user_challenges_status');
        });

        Schema::table('challenges', function (Blueprint $table) {
            $table->dropIndex('idx_challenges_active_dates');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('idx_products_category_available');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_role');
        });
    }
};
