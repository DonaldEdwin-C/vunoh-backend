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
    Schema::create('listings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('provider_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
        $table->string('title');
        $table->text('description');
        $table->decimal('price', 10, 2)->nullable();
        $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
        $table->decimal('min_investment', 10, 2)->nullable();
        $table->decimal('expected_return', 10, 2)->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('listings');
}

};
