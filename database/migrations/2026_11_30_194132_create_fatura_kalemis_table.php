<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fatura_kalemis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('fatura_id')
                ->constrained('faturas')
                ->restrictOnDelete();

            $table->foreignId('irsaliye_kalemi_id')
                ->unique()
                ->constrained('irsaliye_kalemis')
                ->restrictOnDelete();

            $table->foreignId('urun_id')
                ->constrained('uruns')
                ->restrictOnDelete();

            $table->decimal('miktar', 15, 3);
            $table->decimal('birim_fiyat', 15, 2);

            $table->decimal('iskonto_orani', 5, 2)->default(0);
            $table->decimal('iskonto_tutari', 15, 2)->default(0);

            $table->decimal('kdv_orani', 5, 2)->default(0);
            $table->decimal('kdv_tutari', 15, 2)->default(0);

            $table->decimal('satir_toplami', 15, 2);

            $table->timestamps();

            $table->index(['fatura_id', 'urun_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fatura_kalemis');
    }
};
