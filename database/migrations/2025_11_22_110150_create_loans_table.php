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
    Schema::create('loans', function (Blueprint $table) {
        $table->id();
        $table->string('loan_code', 8)->unique();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->dateTime('borrow_date');
        $table->dateTime('due_date');
        $table->dateTime('return_date')->nullable();
        $table->string('status')->default('diajukan');
        $table->boolean('is_extended')->default(false);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
