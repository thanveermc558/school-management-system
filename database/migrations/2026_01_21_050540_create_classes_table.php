<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('name');  // Remove unique() from here
            $table->string('section')->nullable();
            $table->timestamps();
            
            // Add unique constraint on combination of name + section
            $table->unique(['name', 'section']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};