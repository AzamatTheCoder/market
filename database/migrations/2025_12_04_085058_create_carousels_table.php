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
       Schema::create('carousels', function (Blueprint $table) {
    $table->id();
    $table->string('image');   // rasm
    $table->string('title')->nullable(); // optional
    $table->string('description')->nullable(); // optional
    $table->boolean('status')->default(1); // 1 = active
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carousels');
    }
};
