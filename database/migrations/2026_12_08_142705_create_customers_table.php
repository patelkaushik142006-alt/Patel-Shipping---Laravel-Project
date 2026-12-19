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
    Schema::create('customers', function (Blueprint $table) {

        $table->id();

        $table->string('customer_code')->unique();

        $table->string('name');
        $table->string('company_name')->nullable();

        $table->string('email')->nullable()->unique();

        $table->string('phone', 15);
        $table->string('alternate_number', 15)->nullable();

        $table->text('address')->nullable();

        $table->string('city')->nullable();
        $table->string('state')->nullable();
        $table->string('pincode', 10)->nullable();

        $table->string('gst_number', 20)->nullable();

        $table->date('registration_date');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
   public function down(): void
{
    Schema::table('customers', function (Blueprint $table) {

        $table->dropUnique(['customer_code']);

        $table->dropColumn([
            'customer_code',
            'company_name',
            'alternate_number',
            'city',
            'state',
            'pincode',
            'gst_number',
            'registration_date'
        ]);

    });
}
};
