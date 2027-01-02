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
            $table->foreignId('user_id')->constrained('users');
            $table->decimal('total_price',10,2)->nullable();
            $table->enum('shipment_status', ['preparing', 'sent', 'recieved','returned'])->default('preparing'); //!  change it to borrower
            $table->string('address')->nullable();
            $table->date('return_date')->nullable();
            $table->enum('paying_status', ['paid', 'unpaid'])->default('unpaid');
            $table->timestamps();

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
