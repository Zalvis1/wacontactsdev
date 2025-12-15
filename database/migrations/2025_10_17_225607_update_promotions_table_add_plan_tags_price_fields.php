<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promotions', function (Blueprint $table) {
            // 🔹 Optional descriptive fields
            $table->string('tags')->nullable()->after('state');
            $table->string('group_link')->nullable()->after('description');
            $table->string('group_image')->nullable()->after('image');

            // 🔹 Pricing and plan logic
            $table->string('plan')->default('basic')->after('tags');
            $table->integer('amount')->default(0)->after('plan');
            $table->decimal('price', 10, 2)->nullable()->after('amount');

            // 🔹 Status control
            $table->boolean('is_active')->default(true)->after('status');

            // 🔹 Indexes
            $table->index(['plan', 'status', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::table('promotions', function (Blueprint $table) {
            $table->dropColumn([
                'tags',
                'group_link',
                'group_image',
                'plan',
                'amount',
                'price',
                'is_active',
            ]);
        });
    }
};
