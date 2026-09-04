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
        Schema::create('borrowings', function (Blueprint $table) {
            $table->id();
            $table->string('borrowing_code')->unique();
            $table->foreignId('item_id')->constrained('items')->onDelete('cascade');
            $table->string('borrower');
            $table->string('department')->nullable();
            $table->unsignedInteger('quantity')->default(1);
            $table->date('borrow_date');
            $table->date('expected_return_date')->nullable();
            $table->date('return_date')->nullable();
            $table->enum('status', [
                'pending',
                'borrowed',
                'returned',
                'overdue',
                'cancelled'
            ])->default('pending');
            $table->string('approved_by')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            // Indexing
            $table->index('borrowing_code');
            $table->index('item_id');
            $table->index('status');
            $table->index('borrow_date');
            $table->index('borrower');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};
