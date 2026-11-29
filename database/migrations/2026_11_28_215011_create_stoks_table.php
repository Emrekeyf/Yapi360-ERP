<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stoks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('urun_id')
                ->constrained('uruns')
                ->restrictOnDelete();

            $table->foreignId('depo_id')
                ->constrained('depos')
                ->restrictOnDelete();

            $table->decimal('miktar', 18, 3)->default(0);

            $table->unique(['urun_id', 'depo_id']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stoks');
    }
};