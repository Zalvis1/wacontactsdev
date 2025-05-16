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
        Schema::create('grouppromotions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255); // Name field with max length of 255
            $table->string('link'); // Link field
            $table->string('image'); // Image field (stores the file path)
            $table->string('gender')->nullable(); // Gender field
            $table->string('state')->nullable(); // State field
            $table->string('duration'); // Duration field
            $table->string('status')->default('active'); // Default status
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grouppromotions');
    }
};
