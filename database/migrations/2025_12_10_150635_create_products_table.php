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
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('description');
                $table->decimal('price', 8, 2);
                $table->decimal('discount', 8, 2)->default(0);
                $table->integer('stock')->default(0);

                // Champs pour mettre en avant / bestseller
                $table->boolean('is_featured')->default(false);
                $table->boolean('is_bestseller')->default(false);
                $table->boolean('is_new')->default(false);


                $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
                $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade');

                $table->text('ingredients')->nullable();
                $table->string('volume')->nullable();
                $table->string('gender')->nullable();
                $table->string('image1')->nullable();
                $table->string('image2')->nullable();
                $table->string('image3')->nullable();
                $table->string('image4')->nullable();
                $table->text('how_use')->nullable();
                
                $table->timestamps();
                $table->engine = 'InnoDB';
            });



    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
