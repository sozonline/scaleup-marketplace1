<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('franchises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('short_description')->nullable();
            $table->string('logo')->nullable();
            $table->json('images')->nullable();
            $table->decimal('investment_min', 15, 2);
            $table->decimal('investment_max', 15, 2);
            $table->integer('payback_period')->nullable(); // месяцев
            $table->decimal('profit_percentage', 5, 2)->nullable();
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('niche_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('level', ['gold', 'silver', 'econom', 'catalog'])->default('econom');
            $table->enum('status', ['draft', 'pending', 'approved', 'rejected'])->default('draft');
            $table->boolean('is_verified_scaleup')->default(false);
            $table->boolean('is_developed_scaleup')->default(false);
            $table->unsignedInteger('views_count')->default(0);
            $table->unsignedInteger('likes_count')->default(0);
            $table->unsignedInteger('applications_count')->default(0);
            $table->unsignedInteger('clicks_count')->default(0);
            $table->decimal('price', 15, 2)->nullable();
            $table->boolean('recommended')->default(false);
            $table->timestamps();
            
            $table->index('level');
            $table->index('status');
            $table->index('recommended');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('franchises');
    }
};

