<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('grouppromotions', function (Blueprint $table) {
            // 🔹 Basic new fields
            $table->unsignedBigInteger('category_id')->nullable()->after('user_id');
            $table->string('slug')->nullable()->after('name');
            $table->string('group_link')->nullable()->after('description');
            $table->string('group_image')->nullable()->after('image');
            $table->string('tags')->nullable()->after('state');

            // 🔹 Plan-based logic
            $table->string('plan')->default('basic')->after('tags');
            $table->integer('amount')->default(0)->after('plan');

            // 🔹 Status enhancements
            $table->boolean('featured')->default(false)->after('status');
            $table->boolean('verified')->default(false)->after('featured');
            $table->boolean('is_active')->default(true)->after('verified');

            // 🔹 Optional indexes
            $table->index(['plan', 'status', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::table('grouppromotions', function (Blueprint $table) {
            $table->dropColumn([
                'category_id',
                'slug',
                'group_link',
                'group_image',
                'tags',
                'plan',
                'amount',
                'featured',
                'verified',
                'is_active',
            ]);
        });
    }
};
