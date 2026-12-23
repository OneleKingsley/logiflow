<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('id');
            $table->string('name')->after('slug');
            $table->string('tagline')->nullable()->after('name');
            $table->unsignedInteger('max_deliveries')->nullable()->after('price');
            $table->unsignedInteger('max_riders')->nullable()->after('max_deliveries');
            $table->unsignedInteger('max_staff')->nullable()->after('max_riders');
            $table->boolean('is_popular')->default(false)->after('active');
            $table->json('features')->nullable()->after('is_popular');
        });
    }

    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn([
                'slug',
                'name',
                'tagline',
                'max_deliveries',
                'max_riders',
                'max_staff',
                'is_popular',
                'features',
            ]);
        });
    }
};