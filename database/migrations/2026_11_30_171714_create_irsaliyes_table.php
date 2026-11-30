<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('irsaliyes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('siparis_id')
                ->constrained('siparis')
                ->restrictOnDelete();

            $table->foreignId('cari_id')
                ->constrained('caris')
                ->restrictOnDelete();

            $table->foreignId('depo_id')
                ->constrained('depos')
                ->restrictOnDelete();

            $table->string('irsaliye_no', 50)->unique();
            $table->date('irsaliye_tarihi');
            $table->string('durum', 30)->default('taslak');
            $table->text('aciklama')->nullable();

            $table->timestamps();

            $table->index(['siparis_id', 'durum']);
            $table->index('irsaliye_tarihi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('irsaliyes');
    }
};
