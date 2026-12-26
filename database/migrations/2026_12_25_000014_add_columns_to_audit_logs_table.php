<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds the columns used by Admin\DashboardController::logAudit()
     * so audit logging does not fail on a fresh database.
     */
    public function up(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            if (! Schema::hasColumn('audit_logs', 'action')) {
                $table->string('action')->after('id');
            }
            if (! Schema::hasColumn('audit_logs', 'resource')) {
                $table->string('resource')->nullable()->after('action');
            }
            if (! Schema::hasColumn('audit_logs', 'actor')) {
                $table->string('actor')->nullable()->after('resource');
            }
            if (! Schema::hasColumn('audit_logs', 'actor_role')) {
                $table->string('actor_role')->nullable()->after('actor');
            }
            if (! Schema::hasColumn('audit_logs', 'tenant_id')) {
                $table->unsignedBigInteger('tenant_id')->nullable()->after('actor_role');
            }
            if (! Schema::hasColumn('audit_logs', 'at')) {
                $table->timestamp('at')->nullable()->after('tenant_id');
                $table->index('at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('audit_logs', function (Blueprint $table) {
            foreach (['at', 'tenant_id', 'actor_role', 'actor', 'resource', 'action'] as $column) {
                if (Schema::hasColumn('audit_logs', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
