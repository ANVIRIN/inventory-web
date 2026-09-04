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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('item_code')->unique();
            $table->string('name');
            $table->foreignId('category_id')->constrained('categories')->onDelete('restrict');
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->string('serial_number')->nullable();
            $table->text('specification')->nullable();
            $table->integer('quantity')->default(0);
            $table->string('unit')->default('unit');
            $table->enum('condition', [
                'baik',
                'rusak_ringan',
                'rusak_berat',
                'dalam_perbaikan',
                'hilang'
            ])->default('baik');
            $table->enum('status', [
                'tersedia',
                'digunakan',
                'dipinjam',
                'disimpan',
                'dikeluarkan',
                'tidak_aktif'
            ])->default('tersedia');
            $table->foreignId('location_id')->nullable()->constrained('locations')->nullOnDelete();
            $table->string('responsible_person')->nullable();
            $table->date('acquisition_date')->nullable();
            $table->decimal('acquisition_price', 15, 2)->nullable()->default(0);
            $table->string('source')->nullable();
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();

            // Indexing for high-frequency queries
            $table->index('item_code');
            $table->index('serial_number');
            $table->index('category_id');
            $table->index('location_id');
            $table->index('status');
            $table->index('condition');
            $table->index('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
