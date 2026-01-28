<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            if (!Schema::hasColumn('bookings', 'tanggal')) {
                $table->date('tanggal')->after('package_id');
            }

            if (!Schema::hasColumn('bookings', 'jumlah_orang')) {
                $table->integer('jumlah_orang')->after('tanggal');
            }

            if (!Schema::hasColumn('bookings', 'total')) {
                $table->bigInteger('total')->after('jumlah_orang');
            }

            if (!Schema::hasColumn('bookings', 'status')) {
                $table->string('status')->default('active')->after('total');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // optional
        });
    }
};

