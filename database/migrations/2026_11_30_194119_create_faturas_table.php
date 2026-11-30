<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faturas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('irsaliye_id')
                ->unique()
                ->constrained('irsaliyes')
                ->restrictOnDelete();

            $table->foreignId('cari_id')
                ->constrained('caris')
                ->restrictOnDelete();

            $table->string('fatura_no', 50)->unique();
            $table->date('fatura_tarihi');
            $table->date('vade_tarihi')->nullable();

            $table->string('durum', 30)->default('acik');
            $table->char('para_birimi', 3)->default('TRY');

            $table->decimal('ara_toplam', 15, 2)->default(0);
            $table->decimal('iskonto_tutari', 15, 2)->default(0);
            $table->decimal('kdv_tutari', 15, 2)->default(0);
            $table->decimal('genel_toplam', 15, 2)->default(0);

            $table->text('aciklama')->nullable();

            $table->timestamps();

            $table->index(['cari_id', 'fatura_tarihi']);
            $table->index(['durum', 'vade_tarihi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faturas');
    }
};
