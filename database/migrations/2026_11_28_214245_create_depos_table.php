<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('depos', function (Blueprint $table) {
            $table->id();

            $table->string('depo_kodu', 50)->unique();
            $table->string('depo_adi');

            $table->text('adres')->nullable();
            $table->string('il', 100)->nullable();
            $table->string('ilce', 100)->nullable();

            $table->string('sorumlu')->nullable();
            $table->string('telefon', 30)->nullable();

            $table->boolean('aktif')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('depos');
    }
};