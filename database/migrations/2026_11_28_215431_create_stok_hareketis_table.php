
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stok_hareketleri', function (Blueprint $table) {
            $table->id();

            $table->foreignId('urun_id')
                ->constrained('uruns')
                ->restrictOnDelete();

            $table->foreignId('depo_id')
                ->constrained('depos')
                ->restrictOnDelete();

            $table->foreignId('hedef_depo_id')
                ->nullable()
                ->constrained('depos')
                ->restrictOnDelete();

            $table->foreignId('cari_id')
                ->nullable()
                ->constrained('caris')
                ->restrictOnDelete();

            $table->enum('hareket_tipi', [
                'giris',
                'cikis',
                'transfer'
            ]);

            $table->decimal('miktar', 18, 3);
            $table->decimal('birim_fiyat', 18, 2)->nullable();

            $table->dateTime('islem_tarihi');
            $table->string('belge_no', 100)->nullable();
            $table->text('aciklama')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_hareketleri');
    }
};
