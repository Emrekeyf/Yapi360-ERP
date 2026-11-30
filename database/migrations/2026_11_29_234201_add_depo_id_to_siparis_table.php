<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('siparis', 'depo_id')) {
            Schema::table('siparis', function (Blueprint $table) {
                $table->foreignId('depo_id')
                    ->nullable()
                    ->after('cari_id')
                    ->constrained('depos')
                    ->restrictOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('siparis', 'depo_id')) {
            Schema::table('siparis', function (Blueprint $table) {
                $table->dropForeign(['depo_id']);
                $table->dropColumn('depo_id');
            });
        }
    }
};
