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
        Schema::create('exhibitor_manuals', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('name')->nullable();
            $table->string('slug', 191)->unique();
            $table->string('ex_manual_pdf')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exhibitor_manuals');
    }
};
