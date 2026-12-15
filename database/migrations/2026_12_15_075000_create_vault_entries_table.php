<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vault_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 150);
            $table->string('url', 500)->nullable();
            $table->string('username', 255)->nullable();
            $table->text('password'); // AES-256 verschlüsselt über Model-Cast
            $table->text('notes')->nullable(); // AES-256 verschlüsselt über Model-Cast
            $table->string('category', 40)->default('einkaufen');
            $table->boolean('is_shared')->default(false);
            $table->boolean('is_favorite')->default(false);
            $table->unsignedSmallInteger('reminder_days')->nullable();
            $table->timestamp('password_changed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vault_entries');
    }
};
