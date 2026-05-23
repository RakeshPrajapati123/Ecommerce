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

    $table->foreignId('user_id')
          ->constrained()
          ->onDelete('cascade');

    // Order identifiers
    $table->string('order_number')->unique();
    $table->string('invoice_number')->nullable();

    // Customer details
    $table->string('name');
    $table->string('email');
    $table->string('phone');

    // Shipping address
    $table->text('address');
    $table->string('city');
    $table->string('state');
    $table->string('pincode');

    // Amounts
    $table->decimal('total_amount', 10, 2);
    $table->decimal('discount_amount', 10, 2)->default(0);
    $table->decimal('tax_amount', 10, 2)->default(0);

    // Payment
    $table->string('payment_method')->nullable();
    $table->string('payment_status')->default('pending');

    // Order status
    $table->string('status')->default('pending');

    // Tracking
    $table->string('tracking_number')->nullable();

    $table->timestamp('shipped_at')->nullable();
    $table->timestamp('delivered_at')->nullable();

    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

