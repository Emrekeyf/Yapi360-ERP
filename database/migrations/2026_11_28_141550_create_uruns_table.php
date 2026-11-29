
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uruns', function (Blueprint $table) {
            $table->id();

            $table->string('stok_kodu', 50)->unique();
            $table->string('urun_adi');
            $table->string('kategori', 100)->nullable();

            $table->string('birim', 30);
            $table->string('birim_cevrim', 100)->nullable();

            $table->decimal('alis_fiyati', 18, 2)->nullable();
            $table->decimal('satis_fiyati', 18, 2)->nullable();
            $table->decimal('kdv_orani', 5, 2);

            $table->decimal('kritik_stok', 18, 3)->nullable();

            $table->string('barkod', 50)->nullable();
            $table->string('tedarikci')->nullable();

            $table->boolean('aktif')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uruns');
    }
};
