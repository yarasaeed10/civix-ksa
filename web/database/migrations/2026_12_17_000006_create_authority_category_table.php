<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // جدول وسيط: أي جهة مسؤولة عن أي نوع مشكلة في أي مدينة
        Schema::create('authority_category', function (Blueprint $table) {
            $table->id();
            $table->foreignId('authority_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('city_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            // In each city, one category is handled by exactly one authority.
            $table->unique(['city_id', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('authority_category');
    }
};
