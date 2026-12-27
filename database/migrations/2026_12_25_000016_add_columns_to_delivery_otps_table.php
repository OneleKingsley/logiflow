<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds the columns used by the OTP verification flow:
     * - delivery_id FK to deliveries
     * - code, status, expires_at, attempts, max_attempts
     */
    public function up(): void
    {
        Schema::table('delivery_otps', function (Blueprint $table) {
            if (! Schema::hasColumn('delivery_otps', 'delivery_id')) {
                $table->unsignedBigInteger('delivery_id')->nullable()->after('id');
                $table->foreign('delivery_id')->references('id')->on('deliveries')->onDelete('cascade');
            }
            if (! Schema::hasColumn('delivery_otps', 'code')) {
                $table->string('code')->nullable()->after('delivery_id');
            }
            if (! Schema::hasColumn('delivery_otps', 'status')) {
                $table->string('status')->default('active')->after('code');
            }
            if (! Schema::hasColumn('delivery_otps', 'expires_at')) {
                $table->timestamp('expires_at')->nullable()->after('status');
            }
            if (! Schema::hasColumn('delivery_otps', 'attempts')) {
                $table->unsignedTinyInteger('attempts')->default(0)->after('expires_at');
            }
            if (! Schema::hasColumn('delivery_otps', 'max_attempts')) {
                $table->unsignedTinyInteger('max_attempts')->default(5)->after('attempts');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('delivery_otps', function (Blueprint $table) {
            foreach (['max_attempts', 'attempts', 'expires_at', 'status', 'code', 'delivery_id'] as $column) {
                if (Schema::hasColumn('delivery_otps', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
