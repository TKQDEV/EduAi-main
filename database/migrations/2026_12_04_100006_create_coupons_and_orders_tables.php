<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('description')->nullable();
            $table->enum('type', ['percent', 'fixed']);
            $table->unsignedInteger('value');                 // % hoặc số tiền VND
            $table->unsignedInteger('max_discount')->nullable(); // trần giảm cho loại %
            $table->unsignedInteger('min_order')->default(0);
            $table->unsignedInteger('max_uses')->nullable();  // null = không giới hạn
            $table->unsignedInteger('used_count')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique(); // mã đơn gửi sang VNPay (vnp_TxnRef)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('discount')->default(0);
            $table->unsignedInteger('total');
            $table->foreignId('coupon_id')->nullable()->constrained()->nullOnDelete();
            $table->string('coupon_code', 50)->nullable(); // lưu lại mã đã dùng phòng khi coupon bị xoá
            $table->enum('payment_method', ['vnpay', 'free'])->default('vnpay');
            $table->enum('status', ['pending', 'paid', 'failed', 'refunded'])->default('pending')->index();
            $table->string('transaction_no')->nullable(); // vnp_TransactionNo
            $table->string('bank_code', 20)->nullable();
            $table->json('payment_data')->nullable();     // dữ liệu VNPay trả về để đối soát
            $table->timestamp('paid_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained();
            $table->foreignId('instructor_id')->constrained('users'); // tính doanh thu giảng viên
            $table->string('course_title');   // lưu lại tên tại thời điểm mua
            $table->unsignedInteger('price'); // giá tại thời điểm mua
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('coupons');
    }
};
