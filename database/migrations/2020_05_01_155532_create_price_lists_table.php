<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePriceListsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('price_lists', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('product_type_id');
            $table->unsignedBigInteger('brand_name_id');
            $table->unsignedBigInteger('voltage_id');
            $table->string('price_catalogue');
            $table->string('brochure');

            $table->foreign('category_id')->references('id')->on('product_categories');
            $table->foreign('product_type_id')->references('id')->on('product_types');
            $table->foreign('brand_name_id')->references('id')->on('company_brands');
            $table->foreign('voltage_id')->references('id')->on('voltage_categories');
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
        Schema::dropIfExists('price_lists');
    }
}
