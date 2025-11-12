<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCallsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('calls', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('fk_cust_id');
            $table->date('call_date');
            $table->string('call_type')->nullable();
            $table->unsignedBigInteger('fk_callStatus');
            $table->string('subject');
            $table->integer('hours')->nullable();
            $table->integer('minute')->nullable();
            $table->unsignedBigInteger('fk_relatedTo');
            $table->date('followup_date')->nullable();
            $table->string('discription')->nullable();

            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
            $table->foreign('fk_cust_id')->references('id')->on('customers');
            $table->foreign('fk_callStatus')->references('id')->on('call_statuses');
            $table->foreign('fk_relatedTo')->references('id')->on('call_related_tos');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('calls');
    }
}
