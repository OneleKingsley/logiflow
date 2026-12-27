<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds sender_id column to companies so auth views can display
     * the branded sender ID (e.g. "LOGIFLOW") on delivery SMS.
     */
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            if (! Schema::hasColumn('companies', 'sender_id')) {
                $table->string('sender_id')->nullable()->after('gateway_account_reference');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            if (Schema::hasColumn('companies', 'sender_id')) {
                $table->dropColumn('sender_id');
            }
        });
    }
};
