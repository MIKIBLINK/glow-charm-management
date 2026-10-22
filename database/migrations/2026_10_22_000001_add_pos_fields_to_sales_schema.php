<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('can_access_pos')->default(false);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('customer_id')->nullable()->change();
            $table->foreignId('cashier_id')->nullable()->after('customer_id')->constrained('users')->nullOnDelete();
            $table->string('source', 20)->default('online')->index();
            $table->decimal('cash_received', 10, 2)->nullable();
            $table->decimal('change_due', 10, 2)->default(0);
            $table->string('checkout_token', 80)->nullable()->unique();
            $table->timestamp('refunded_at')->nullable();
            $table->foreignId('refunded_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('refund_reason')->nullable();
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->string('item_type', 20)->default('product')->index();
            $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();
            $table->decimal('line_discount', 10, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropColumn(['item_type', 'service_id', 'line_discount']);
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['cashier_id']);
            $table->dropForeign(['refunded_by_user_id']);
            $table->dropUnique(['checkout_token']);
            $table->dropIndex(['source']);
            $table->dropColumn(['cashier_id', 'source', 'cash_received', 'change_due', 'checkout_token', 'refunded_at', 'refunded_by_user_id', 'refund_reason']);
            $table->foreignId('customer_id')->nullable(false)->change();
        });
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('can_access_pos'));
    }
};
