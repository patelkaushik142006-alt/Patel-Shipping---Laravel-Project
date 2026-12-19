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
    Schema::create('shipments', function (Blueprint $table) {
        $table->id();

        $table->string('shipment_no')->unique();
        $table->unsignedBigInteger('customer_id')->nullable();

        $table->string('sender_name');
        $table->string('sender_mobile', 15);
        $table->text('sender_address');

        $table->string('receiver_name');
        $table->string('receiver_mobile', 15);
        $table->text('receiver_address');

        $table->string('origin');
        $table->string('destination');

        $table->text('goods_description')->nullable();
        $table->integer('quantity')->default(1);
        $table->decimal('weight', 10, 2)->default(0);

        $table->string('transport_mode');
        $table->decimal('shipping_charges', 10, 2)->default(0);

        $table->string('payment_status')->default('Pending');
        $table->string('status')->default('Pending');

        $table->date('shipment_date');
        $table->date('expected_delivery')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
