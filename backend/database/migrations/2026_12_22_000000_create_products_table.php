<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            // Testo breve per le card e per la description SEO
            $table->string('summary', 160);
            $table->text('description');
            // Centesimi interi: 890 = 8,90 €
            $table->unsignedInteger('price_cents');
            $table->unsignedInteger('weight_grams');
            $table->text('ingredients');
            $table->json('allergens');
            $table->unsignedInteger('stock')->default(0);
            $table->string('image_path')->nullable();
            $table->boolean('is_published')->default(false)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
