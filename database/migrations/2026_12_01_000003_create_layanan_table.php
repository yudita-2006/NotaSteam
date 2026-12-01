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
        Schema::create('layanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_motor_id')
                ->constrained('jenis_motor')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('nama_layanan');
            $table->unsignedInteger('harga');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique('jenis_motor_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('layanan');
    }
};
