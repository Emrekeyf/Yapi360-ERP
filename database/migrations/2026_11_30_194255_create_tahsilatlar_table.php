<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tahsilatlar', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cari_id')
                ->constrained('caris')
                ->restrictOnDelete();

            $table->foreignId('fatura_id')
                ->nullable()
                ->constrained('faturas')
                ->restrictOnDelete();

            $table->string('tahsilat_no', 50)->unique();
            $table->date('tarih');

            $table->decimal('tutar', 15, 2);
            $table->char('para_birimi', 3)->default('TRY');

            $table->string('yontem', 20);
            $table->string('banka', 150)->nullable();
            $table->string('referans_no', 100)->nullable();

            $table->string('durum', 30)->default('tamamlandi');
            $table->text('aciklama')->nullable();

            $table->timestamps();

            $table->index(['cari_id', 'tarih']);
            $table->index(['fatura_id', 'durum']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tahsilatlar');
    }
};
