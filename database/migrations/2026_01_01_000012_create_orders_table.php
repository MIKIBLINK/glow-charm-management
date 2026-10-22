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
            $table->string('order_number')->unique();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('subtotal', 10, 2);
            $table->decimal('discount', 10, 2)->default(0.00);
            $table->decimal('delivery_fee', 10, 2)->default(0.00);
            $table->decimal('tax', 10, 2)->default(0.00);
            $table->decimal('total', 10, 2);
            
            $table->enum('fulfillment_type', ['pickup', 'delivery'])->default('pickup');
            $table->string('shipping_name')->nullable();
            $table->string('shipping_phone')->nullable();
            $table->text('shipping_address')->nullable();
            
            $table->enum('order_status', [
                'pending',
                'confirmed',
                'processing',
                'ready_for_pickup',
                'shipped',
                'completed',
                'cancelled'
            ])->default('pending');

            $table->enum('payment_method', ['cash', 'bank_transfer'])->default('cash');
            $table->enum('payment_status', [
                'unpaid',
                'pending_verification',
                'paid',
                'failed',
                'refunded'
            ])->default('unpaid');

            $table->string('payment_reference')->nullable();
            $table->string('payment_proof_path')->nullable();
            $table->foreignId('verified_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['order_status', 'created_at']);
            $table->index(['payment_status', 'created_at']);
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
