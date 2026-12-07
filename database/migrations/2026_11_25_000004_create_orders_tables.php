<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // D1 Pesanan
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('outlet_id')->constrained('outlets');
            $table->foreignId('user_id')->constrained('users');               // pencatat pesanan
            $table->string('nomor_pesanan', 30)->unique();
            $table->string('jenis', 20);                                      // dine_in | online
            $table->string('nama_pelanggan', 100)->nullable();
            $table->text('catatan')->nullable();                              // catatan khusus pelanggan
            $table->string('status', 30)->default('belum_disiapkan');         // belum_disiapkan | selesai_disiapkan
            $table->timestamp('status_diperbarui_at')->nullable();
            $table->foreignId('status_diperbarui_oleh')->nullable()->constrained('users');
            $table->string('kesesuaian', 20)->nullable();                     // sesuai | tidak_sesuai
            $table->text('catatan_pemeriksaan')->nullable();
            $table->foreignId('diperiksa_oleh')->nullable()->constrained('users');
            $table->timestamp('diperiksa_at')->nullable();
            $table->timestamps();

            $table->index(['outlet_id', 'status']);
            $table->index(['outlet_id', 'created_at']);
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('menu_id')->constrained('menus');
            $table->unsignedSmallInteger('jumlah');
            $table->unsignedInteger('harga');                                 // harga saat pesanan dicatat
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
