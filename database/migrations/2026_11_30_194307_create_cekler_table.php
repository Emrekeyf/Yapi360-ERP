<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cekler', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tahsilat_id')
                ->unique()
                ->constrained('tahsilatlar')
                ->restrictOnDelete();

            $table->string('cek_no', 100)->nullable();
            $table->string('banka', 150)->nullable();

            $table->date('vade_tarihi');
            $table->decimal('tutar', 15, 2);

            $table->string('durum', 30)->default('portfoyde');

            $table->timestamps();

            $table->index(['durum', 'vade_tarihi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cekler');
    }
};
