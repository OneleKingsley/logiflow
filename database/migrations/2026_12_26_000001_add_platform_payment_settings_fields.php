<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds the Super Admin platform payment settings columns
     * to the existing platform_payment_settings table
     * so the onboarding flow can render Tech Solution Hub
     * bank details, support email, and WhatsApp number.
     */
    public function up(): void
    {
        Schema::table('platform_payment_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('platform_payment_settings', 'bank_name')) {
                $table->string('bank_name')->nullable()->after('mode');
            }
            if (! Schema::hasColumn('platform_payment_settings', 'account_name')) {
                $table->string('account_name')->nullable()->after('bank_name');
            }
            if (! Schema::hasColumn('platform_payment_settings', 'account_number')) {
                $table->string('account_number')->nullable()->after('account_name');
            }
            if (! Schema::hasColumn('platform_payment_settings', 'bank_code_or_sort_code')) {
                $table->string('bank_code_or_sort_code')->nullable()->after('account_number');
            }
            if (! Schema::hasColumn('platform_payment_settings', 'support_email')) {
                $table->string('support_email')->nullable()->after('bank_code_or_sort_code');
            }
            if (! Schema::hasColumn('platform_payment_settings', 'whatsapp_number')) {
                $table->string('whatsapp_number')->nullable()->after('support_email');
            }
            if (! Schema::hasColumn('platform_payment_settings', 'payment_instructions')) {
                $table->text('payment_instructions')->nullable()->after('whatsapp_number');
            }
            if (! Schema::hasColumn('platform_payment_settings', 'updated_by')) {
                $table->unsignedBigInteger('updated_by')->nullable()->after('payment_instructions');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('platform_payment_settings', function (Blueprint $table) {
            foreach (['updated_by', 'payment_instructions', 'whatsapp_number', 'support_email', 'bank_code_or_sort_code', 'account_number', 'account_name', 'bank_name'] as $column) {
                if (Schema::hasColumn('platform_payment_settings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
