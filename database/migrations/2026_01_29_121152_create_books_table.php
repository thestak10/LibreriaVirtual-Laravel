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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('isbn',17)->unique();
            $table->string('title');
            $table->string('author');
            $table->decimal('price',6,2);             //precio de 6 digitos y dos de ellos decimales
            $table->string('image_cover')->nullable();
            $table->unsignedInteger('stock')->default(0);   //Con unsigned evito numero negativos
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
