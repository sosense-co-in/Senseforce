<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuotationBuybackItemsTable extends Migration
{
    public function up()
    {
        Schema::create('quotation_buyback_items', function (Blueprint $table) {
            $table->bigIncrements('id'); // Changed from $table->id() to $table->bigIncrements('id')
            $table->unsignedBigInteger('quotation_id');
            $table->string('item_desc');
            $table->decimal('cost_per_unit', 10, 2);
            $table->integer('qty');
            $table->decimal('total_cost', 10, 2);
            $table->timestamps();

            $table->foreign('quotation_id')
                  ->references('id')
                  ->on('quotations')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('quotation_buyback_items');
    }
}
