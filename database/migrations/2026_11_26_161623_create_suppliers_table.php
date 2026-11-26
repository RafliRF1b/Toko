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
        // create_suppliers_table
Schema::create('suppliers', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('phone', 20)->nullable();
    $table->text('address')->nullable();
    $table->timestamps();
});

// create_purchase_orders_table
Schema::create('purchase_orders', function (Blueprint $table) {
    $table->id();
    $table->string('po_number')->unique();
    $table->foreignId('supplier_id')->constrained();
    $table->foreignId('user_id')->constrained();
    $table->date('order_date');
    $table->unsignedBigInteger('total');
    $table->text('notes')->nullable();
    $table->timestamps();
});

// create_purchase_order_details_table
Schema::create('purchase_order_details', function (Blueprint $table) {
    $table->id();
    $table->foreignId('purchase_order_id')->constrained()->cascadeOnDelete();
    $table->foreignId('product_id')->constrained();
    $table->unsignedInteger('qty');
    $table->unsignedBigInteger('cost_price');
    $table->unsignedBigInteger('subtotal');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
