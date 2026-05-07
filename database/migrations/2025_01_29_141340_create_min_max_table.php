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
        Schema::create('min_max', function (Blueprint $table) {
            $table->id('id_minmax');
            $table->unsignedBigInteger('id_sparepart');
            $table->integer('stok');
            $table->integer('daily_usage');
            $table->integer('max_usage');
            $table->integer('lead_time');
            $table->integer('safety_stock');
            $table->integer('stok_min');
            $table->integer('stok_max');
            $table->integer('restock');
            $table->enum('status', ['aman', 'restock','overstock']);
            $table->timestamps();
            $table->foreign('id_sparepart')->references('id_sparepart')->on('sparepart')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('min_max');
    }
};
