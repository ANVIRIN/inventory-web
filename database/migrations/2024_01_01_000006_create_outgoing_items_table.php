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
        Schema::create('outgoing_items', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_code')->unique();
            $table->foreignId('item_id')->constrained('items')->onDelete('cascade');
            $table->unsignedInteger('quantity');
            $table->date('transaction_date');
            $table->string('destination')->nullable();
            $table->string('recipient')->nullable();
            $table->string('purpose')->nullable();
            $table->string('approved_by')->nullable();
            $table->string('issued_by')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            // Indexing
            $table->index('transaction_code');
            $table->index('item_id');
            $table->index('transaction_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('outgoing_items');
    }
};
