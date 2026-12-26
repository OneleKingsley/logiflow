<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_requests', function (Blueprint $table) {
            $table->string('company_name')->nullable();
            $table->string('legal_name')->nullable();
            $table->string('full_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('plan_id')->nullable();
            $table->string('payment_status')->default('pending_verification');
            $table->string('payment_reference')->nullable();
            $table->integer('payment_amount')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('company_requests', function (Blueprint $table) {
            $table->dropColumn(['company_name','legal_name','full_name','email','phone','plan_id','payment_status','payment_reference','payment_amount']);
        });
    }
};