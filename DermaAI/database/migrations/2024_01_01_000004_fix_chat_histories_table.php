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
        // Kiểm tra xem bảng có tồn tại không
        if (Schema::hasTable('chat_histories')) {
            // Kiểm tra xem có cột updated_at không
            if (!Schema::hasColumn('chat_histories', 'updated_at')) {
                Schema::table('chat_histories', function (Blueprint $table) {
                    $table->timestamp('updated_at')->nullable();
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Không cần rollback cho migration này
    }
};
