<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('promotions', function (Blueprint $table) {
            $table->boolean('featured')->default(false)->after('user_id');
            $table->boolean('verified')->default(false)->after('featured');

            $table->index(['featured', 'verified']);
        });
    }

    public function down(): void
    {
        Schema::table('promotions', function (Blueprint $table) {
            $table->dropColumn(['featured', 'verified']);
        });
    }
};
