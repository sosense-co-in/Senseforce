<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCOPFSTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('copf', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('copf_no');
            $table->date('date');
            $table->string('po_no');
            $table->date('po_date')->nullable();
            $table->string('po_file')->nullable();
            $table->unsignedBigInteger('account_id')->nullable();
            $table->unsignedBigInteger('oppt_id')->nullable();
            $table->string('contact_name')->nullable();
            $table->string('telephone')->nullable();
            $table->string('fax_no')->nullable();
            $table->string('email')->nullable();
            $table->string('gst_no')->nullable();
            $table->string('vat_no')->nullable();
            $table->date('delivery_date')->nullable();
            $table->string('taxes_gst')->nullable();
            $table->string('applicable_gst')->nullable();
            $table->string('freight')->nullable();
            $table->string('other')->nullable();
            $table->string('payment_terms')->nullable();
            $table->mediumText('remarks')->nullable();
            $table->string('status')->nullable();
            $table->string('acc_nett_proc_cost')->nullable();
            $table->string('acc_applicable_tax')->nullable();
            $table->string('acc_freight')->nullable();
            $table->string('acc_install_charge')->nullable();
            $table->string('acc_credit_share')->nullable();
            $table->string('acc_order_value')->nullable();
            $table->string('acc_cont_value')->nullable();
            $table->unsignedInteger('accountant_id')->nullable();
            $table->unsignedInteger('approve_by')->nullable();
            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();

            $table->foreign('account_id')->references('id')->on('accounts')->onDelete('cascade');
            $table->foreign('oppt_id')->references('id')->on('opportunities')->onDelete('cascade');
            $table->foreign('accountant_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('approve_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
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
        Schema::dropIfExists('copf');
    }
}
