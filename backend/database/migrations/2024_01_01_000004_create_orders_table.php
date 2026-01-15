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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique(); // 주문번호 (예: ORD-20240101-0001)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('tour_id')->constrained('tours')->onDelete('cascade');
            $table->integer('quantity'); // 인원수
            $table->decimal('unit_price', 10, 2); // 투어 단가 (주문 시점 가격)
            $table->decimal('total_price', 10, 2); // 총 금액
            $table->date('tour_date'); // 투어 예정일
            $table->enum('status', ['pending', 'paid', 'confirmed', 'canceled', 'refunded'])->default('pending');
            $table->text('cancel_reason')->nullable(); // 취소 사유
            $table->timestamps();
            
            $table->index('order_number');
            $table->index('user_id');
            $table->index('status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
