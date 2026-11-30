<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siparis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cari_id')
                ->constrained('caris')
                ->restrictOnDelete();

            $table->string('siparis_no', 50)->unique();
            $table->date('siparis_tarihi');
            $table->date('teslim_tarihi')->nullable();

            $table->string('durum', 30)->default('beklemede');
            $table->text('aciklama')->nullable();

            $table->decimal('ara_toplam', 15, 2)->default(0);
            $table->decimal('iskonto_tutari', 15, 2)->default(0);
            $table->decimal('kdv_tutari', 15, 2)->default(0);
            $table->decimal('genel_toplam', 15, 2)->default(0);

            $table->string('para_birimi', 3)->default('TRY');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siparis');
    }
};
