<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // البلاغات: قلب المنصة
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_code')->unique(); // CVX-2026-000123

            // Who reported (null = anonymous) and what the AI decided
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('authority_id')->nullable()->constrained()->nullOnDelete();

            // Where
            $table->foreignId('region_id')->constrained();
            $table->foreignId('city_id')->constrained();
            $table->foreignId('neighborhood_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('lat', 10, 7);
            $table->decimal('lng', 10, 7);

            // What
            $table->string('photo_path');
            $table->text('description')->nullable();

            // AI output
            $table->unsignedTinyInteger('severity')->nullable(); // 1-5
            $table->float('ai_confidence')->nullable();          // 0.0-1.0
            $table->json('embedding')->nullable();               // image vector for duplicate detection

            // Ranking and duplicates
            $table->float('priority_score')->default(0);
            $table->unsignedInteger('reporters_count')->default(1);
            $table->foreignId('duplicate_of_id')->nullable()->constrained('reports')->nullOnDelete();

            // Lifecycle
            $table->string('status')->default('new'); // see App\Enums\ReportStatus
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['city_id', 'status']);
            $table->index(['authority_id', 'status', 'priority_score']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
