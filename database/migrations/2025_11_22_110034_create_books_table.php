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
        $table->string('title');
        $table->string('author');
        $table->date('published_at')->nullable();
        $table->text('synopsis')->nullable();
        $table->string('cover_path')->nullable();
        $table->integer('quantity')->default(0);
        $table->json('genres')->nullable();
        $table->float('avg_rating')->default(0);
        $table->integer('rating_count')->default(0);
        $table->integer('borrow_count')->default(0);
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
