<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('listing_id')->constrained('listings')->onDelete('cascade');
            $table->enum('status', ['pending', 'accepted', 'rejected', 'countered', 'completed'])->default('pending');
            $table->timestamp('request_date')->useCurrent();
            $table->timestamp('delivery_date')->nullable();
            $table->text('counter_note')->nullable();
            $table->decimal('price_offered', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};
