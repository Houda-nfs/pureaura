<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Relations
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('delivery_id')->nullable()->constrained('deliveries')->nullOnDelete();

            // Client information
            $table->string('name');
            $table->string('phone', 20);
            $table->string('address');
            $table->string('city', 100);

            // Payment & order info
            $table->string('payment_method'); // cash, card, paypal, etc.
            $table->decimal('total', 10, 2);

            // Status
            $table->string('status')->default('pending');          // pending, processing, completed, cancelled
            $table->string('payment_status')->default('pending');  // pending, paid, failed

            $table->timestamps();

            $table->engine = 'InnoDB';
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
