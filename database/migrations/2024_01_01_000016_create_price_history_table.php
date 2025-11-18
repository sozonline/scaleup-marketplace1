<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('price_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('franchise_id')->constrained()->onDelete('cascade');
            $table->decimal('old_price', 15, 2)->nullable();
            $table->decimal('new_price', 15, 2);
            $table->timestamp('changed_at');
            $table->timestamps();
            
            $table->index(['franchise_id', 'changed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('price_history');
    }
};

