<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRevisedQtnTCSSTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('revised_qtn_tc', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('quotation_id')->nullable();
            $table->string('tc_name');
            $table->text('tc_desc');
            $table->unsignedBigInteger('tc_id')->nullable();

            $table->timestamps();
            $table->foreign('quotation_id')->references('id')->on('quotation_revised');
            $table->foreign('tc_id')->references('id')->on('quotation_t_c_s');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('revised_qtn_tc');
    }
}
