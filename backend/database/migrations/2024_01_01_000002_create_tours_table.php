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
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->enum('category', ['general', 'k-culture', 'vip'])->default('general');
            $table->decimal('price', 10, 2); // 가격 (최대 999,999,999.99)
            $table->string('duration'); // 예: "3일 2박"
            $table->string('location'); // 위치
            $table->string('image_url')->nullable();
            $table->integer('max_participants')->nullable();
            $table->json('available_dates')->nullable(); // JSON 배열: ["2024-06-15", "2024-06-22"]
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('category');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
