<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cari_hareketleri', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cari_id')
                ->constrained('caris')
                ->restrictOnDelete();

            $table->foreignId('fatura_id')
                ->nullable()
                ->constrained('faturas')
                ->restrictOnDelete();

            $table->foreignId('tahsilat_id')
                ->nullable()
                ->constrained('tahsilatlar')
                ->restrictOnDelete();

            $table->date('tarih');

            $table->string('belge_tipi', 30);
            $table->unsignedBigInteger('belge_id')->nullable();
            $table->string('belge_no', 100)->nullable();

            $table->text('aciklama')->nullable();

            $table->decimal('borc', 15, 2)->default(0);
            $table->decimal('alacak', 15, 2)->default(0);

            $table->char('para_birimi', 3)->default('TRY');

            $table->timestamps();

            $table->index(['cari_id', 'tarih']);
            $table->index(['belge_tipi', 'belge_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cari_hareketleri');
    }
};
