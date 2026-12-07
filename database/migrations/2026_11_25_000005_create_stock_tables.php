<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_items', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('satuan', 30);       // contoh: takaran, potong, liter
            $table->timestamps();
        });

        // D2 Stok Harian
        Schema::create('daily_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('outlet_id')->constrained('outlets');
            $table->foreignId('stock_item_id')->constrained('stock_items');
            $table->foreignId('user_id')->constrained('users');               // pencatat
            $table->date('tanggal');
            $table->string('shift', 20);                                      // pagi | sore
            $table->decimal('stok_awal', 10, 2);
            $table->decimal('tambahan', 10, 2)->default(0);
            $table->decimal('terjual', 10, 2);
            $table->decimal('sisa', 10, 2);
            $table->timestamps();                                             // created_at = waktu pencatatan

            $table->unique(['outlet_id', 'stock_item_id', 'tanggal', 'shift']);
            $table->index(['outlet_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_stocks');
        Schema::dropIfExists('stock_items');
    }
};
