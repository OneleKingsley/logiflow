<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds reviewed_by and reviewed_at columns to company_requests so
     * Admin\DashboardController::approveRequest and ::rejectRequest do not
     * fail with a 500 on a fresh database.
     */
    public function up(): void
    {
        Schema::table('company_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('company_requests', 'reviewed_by')) {
                $table->unsignedBigInteger('reviewed_by')->nullable()->after('payment_amount');
            }
            if (! Schema::hasColumn('company_requests', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_requests', function (Blueprint $table) {
            if (Schema::hasColumn('company_requests', 'reviewed_at')) {
                $table->dropColumn('reviewed_at');
            }
            if (Schema::hasColumn('company_requests', 'reviewed_by')) {
                $table->dropColumn('reviewed_by');
            }
        });
    }
};
