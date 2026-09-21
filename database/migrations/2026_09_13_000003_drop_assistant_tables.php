<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('assistant_messages');
        Schema::dropIfExists('assistant_conversations');
    }

    public function down(): void
    {
        Schema::create('assistant_conversations', function ($table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('context_type')->nullable();
            $table->unsignedBigInteger('context_id')->nullable();
            $table->boolean('is_read_by_admin')->default(false);
            $table->timestamps();
        });

        Schema::create('assistant_messages', function ($table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('assistant_conversations')->cascadeOnDelete();
            $table->enum('role', ['user', 'assistant', 'admin']);
            $table->text('body');
            $table->timestamps();
        });
    }
};
