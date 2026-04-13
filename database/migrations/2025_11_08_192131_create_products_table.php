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

            $table->string('name');                     // Mahsulot nomi
            $table->decimal('price', 10, 2)->nullable(); // Narxi, nullable, buyurtma asosida bo‘lishi mumkin
            $table->string('image')->nullable();       // Rasm yo‘li
            $table->string('short_text')->nullable();  // Qisqa tavsif
            $table->integer('discount_percent')->nullable(); // Chegirma %
            $table->boolean('in_stock')->default(1);   // Mavjudlik (1 = mavjud, 0 = buyurtma asosida)

            // Kategoriya bilan bog‘lanish
            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->cascadeOnDelete();

            $table->timestamps();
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
