<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuotationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quotations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('quotation_no');
            $table->string('subject');
            $table->mediumText('note')->nullable();
            $table->date('date');
            $table->integer('validity');
            $table->unsignedBigInteger('fk_cust_id')->nullable();
            $table->unsignedBigInteger('fk_temp_id')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('status')->default('open')->nullable();
            $table->mediumText('reamart')->nullable();
            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();

            $table->foreign('fk_cust_id')->references('id')->on('customers');
            // $table->foreign('fk_cust_id')->references('id')->on('quotation_templates');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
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
        Schema::dropIfExists('quotations');
    }
}
