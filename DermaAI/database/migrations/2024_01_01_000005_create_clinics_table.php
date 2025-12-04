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
        Schema::create('clinics', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Tên phòng khám
            $table->string('hotline'); // Số điện thoại
            $table->text('address'); // Địa chỉ
            $table->string('city'); // Thành phố
            $table->string('district')->nullable(); // Quận/huyện
            $table->decimal('latitude', 10, 8)->nullable(); // Vĩ độ
            $table->decimal('longitude', 11, 8)->nullable(); // Kinh độ
            $table->text('description')->nullable(); // Mô tả
            $table->string('specialties')->nullable(); // Chuyên khoa
            $table->string('working_hours')->nullable(); // Giờ làm việc
            $table->boolean('is_active')->default(true); // Trạng thái hoạt động
            $table->timestamps();
            
            $table->index(['city', 'district']);
            $table->index(['latitude', 'longitude']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clinics');
    }
};
