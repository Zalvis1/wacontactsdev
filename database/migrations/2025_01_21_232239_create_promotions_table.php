<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('promotions', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('name', 255); // Name field with max length of 255
            $table->string('phone', 20); // Phone field with max length of 20
            $table->string('description', 255); // Description field (nullable)
            $table->string('image'); // Image field (stores the file path)
            $table->string('gender'); // Gender field
            $table->string('state'); // State field
            $table->string('duration'); // Duration field
            $table->string('status')->default('active'); // Default status
            $table->timestamps(); // Created at and updated at timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
