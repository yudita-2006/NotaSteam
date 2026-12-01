<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('no_nota', 30)->unique();
            $table->dateTime('tanggal');
            $table->string('plat_nomor', 20);
            $table->foreignId('jenis_motor_id')
                ->constrained('jenis_motor')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('layanan_id')
                ->constrained('layanan')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('metode_pembayaran', 20)->nullable();
            $table->string('status', 30)->default('menunggu_pembayaran');
            $table->unsignedInteger('total_bayar');
            $table->unsignedInteger('jumlah_bayar')->nullable();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->timestamps();

            $table->index(['tanggal', 'status']);
            $table->index(['plat_nomor', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transaksi');
    }
};
