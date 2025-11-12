<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use phpDocumentor\Reflection\Types\Nullable;

class CreateConveyancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('conveyances', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('created_by')->nullable();
            $table->date('date')->nullable();
            $table->string('from_locations');
            $table->string('to_locations');
            $table->string('company_name');
            $table->string('opening_reading')->nullable();
            $table->string('closing_reading')->nullable();
            $table->mediumText('route')->nullable();
            $table->mediumText('purpose')->nullable();
            $table->string('approx_starting_time')->nullable();
            $table->string('approx_ending_time')->nullable();
            $table->string('duration')->nullable();
            $table->string('opt_km')->nullable();
            $table->mediumText('remark')->nullable();
            $table->string('km')->nullable();
            $table->string('total')->nullable();
            $table->boolean('status')->default(0);
            $table->string('convyence_price_bike')->default(2.75);
            $table->string('convyence_price_car')->default(5);
            $table->unsignedInteger('approved_by')->nullable();
            $table->timestamps();
            $table->foreign('approved_by')->references('id')->on('users');
            $table->foreign('created_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('conveyances');
    }
}
