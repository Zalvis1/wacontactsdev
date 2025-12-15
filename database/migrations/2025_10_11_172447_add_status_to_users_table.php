<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_verified')->default(false)->after('email');
            $table->boolean('is_featured')->default(false)->after('is_verified');
            $table->string('plan_tier')->nullable()->after('is_featured'); // e.g. 'basic', 'pro', 'premium'
            $table->timestamp('plan_expires_at')->nullable()->after('plan_tier');

            // indexes for fast lookups
            $table->index(['is_verified', 'is_featured', 'plan_tier', 'plan_expires_at']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_verified', 'is_featured', 'plan_tier', 'plan_expires_at']);
        });
    }
};

