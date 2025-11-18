<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('franchise_clicks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('franchise_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('ip_address')->nullable();
            $table->enum('click_type', ['phone', 'email', 'website'])->default('website');
            $table->timestamp('created_at');
            
            $table->index(['franchise_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('franchise_clicks');
    }
};

