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
            
            $table->string('title');

            $table->string('short_description');
            $table->text('full_description');

            $table->decimal('price', 10, 2)->default(0);

            $table->unsignedTinyInteger('age_limit');

            $table->string('image_url')->nullable();

            $table->string('screenshot1')->nullable();
            $table->string('screenshot2')->nullable();
            $table->string('screenshot3')->nullable();

            $table->boolean('is_on_sale')->default(false);
            $table->boolean('is_top_game')->default(false);
            $table->boolean('is_active')->default(true);

            $table->foreignId('category_id')
                  ->constrained();

            $table->timestamps();
            $table->softDeletes();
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
