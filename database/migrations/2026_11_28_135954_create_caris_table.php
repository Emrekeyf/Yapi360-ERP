<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('caris', function (Blueprint $table) {
            $table->id();

            $table->string('cari_kodu', 50)->unique();
            $table->string('unvan');

            $table->enum('cari_tipi', [
                'musteri',
                'tedarikci',
                'her_ikisi'
            ]);

            $table->string('vergi_no', 11)->nullable();
            $table->string('vergi_dairesi')->nullable();
            $table->string('telefon', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('il', 100)->nullable();
            $table->string('ilce', 100)->nullable();
            $table->text('adres')->nullable();

            $table->decimal('risk_limiti', 18, 2)->nullable();
            $table->boolean('limitsiz_risk')->default(false);

            $table->decimal('acilis_bakiyesi', 18, 2)->nullable();
            $table->enum('bakiye_yonu', ['B', 'A'])->nullable();
            $table->char('doviz', 3)->nullable();
            $table->date('acilis_bakiye_tarihi')->nullable();

            $table->date('son_islem_tarihi')->nullable();
            $table->string('satisci')->nullable();
            $table->text('notlar')->nullable();

            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('caris');
    }
};