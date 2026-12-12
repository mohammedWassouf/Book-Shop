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
            $table->foreignId('author_id')->constrained('authors');
            $table->string('title')->index()->unique();
            $table->unsignedInteger('quantity')->default(0);  //no negative values
            $table->decimal('price', 10, 2);
            $table->decimal('rating', 3, 1)->nullable();;
            $table->date('publish_date')->nullable();
            $table->string('cover')->nullable(); //image
            $table->unsignedInteger('available')->default(0);
            $table->text('description')->nullable();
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
