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
        Schema::create('chat_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('session_id')->nullable(); // Django session ID
            $table->string('chat_type')->default('consultation'); // consultation, diagnosis
            $table->string('diagnosis')->nullable(); // Chẩn đoán nếu có
            $table->json('diagnosis_probabilities')->nullable(); // Xác suất chẩn đoán
            $table->text('user_message');
            $table->text('assistant_response');
            $table->timestamps(); // Thêm cả created_at và updated_at
            $table->index(['user_id', 'created_at']);
            $table->index('session_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat_histories');
    }
};
