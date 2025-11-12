<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuotationEmailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quotation_emails', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('to');
            $table->string('cc')->nullable();
            $table->string('bcc')->nullable();
            $table->string('quotation_no');
            $table->string('subject');
            $table->text('message')->nullable();
            $table->unsignedBigInteger('cust_id');
            $table->unsignedBigInteger('quotation_id');
            $table->unsignedBigInteger('revised_quotation_id');

            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();

            $table->foreign('cust_id')->references('id')->on('customers');
            $table->foreign('quotation_id')->references('id')->on('quotations');
            $table->foreign('revised_quotation_id')->references('id')->on('quotation_revised');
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
        Schema::dropIfExists('quotation_emails');
    }
}
