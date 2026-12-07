<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // D3 Kas Outlet
        Schema::create('cash_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('outlet_id')->constrained('outlets');
            $table->foreignId('user_id')->constrained('users');               // pencatat
            $table->date('tanggal');
            $table->string('shift', 20);                                      // pagi | sore
            $table->string('jenis', 10);                                      // masuk | keluar
            $table->unsignedBigInteger('jumlah');
            $table->string('keterangan');
            $table->timestamps();

            $table->index(['outlet_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_entries');
    }
};
