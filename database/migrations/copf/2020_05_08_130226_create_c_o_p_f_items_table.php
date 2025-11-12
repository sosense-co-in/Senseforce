<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCOPFItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('copf_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('copf_id')->nullable();
            $table->string('product_items');
            $table->string('model');
            $table->bigInteger('rate');
            $table->bigInteger('qty');
            $table->bigInteger('amount');
            $table->foreign('copf_id')->references('id')->on('copf')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('copf_items');
    }
}
