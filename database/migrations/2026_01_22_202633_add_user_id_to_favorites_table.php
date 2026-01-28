<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::table('favorites', function (Blueprint $table) {
        if (!Schema::hasColumn('favorites', 'user_id')) {
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete()
                ->after('id');
        }
    });
}


public function down(): void
{
    Schema::table('favorites', function (Blueprint $table) {
        if (Schema::hasColumn('favorites', 'user_id')) {
            $table->dropForeign(['user_id']); // drop FK dulu
            $table->dropColumn('user_id');    // baru drop kolom
        }
    });
}


};
