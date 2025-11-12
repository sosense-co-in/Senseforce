<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrganizationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('org_name');
            $table->string('line_of_business')->nullable();
            $table->string('email');
            $table->string('mobile_no');
            $table->string('website')->nullable();
            $table->unsignedBigInteger('location_id')->nullable();
            $table->string('address_line1');
            $table->string('address_line2')->nullable();
            $table->unsignedBigInteger('country_id')->nullable();
            $table->unsignedBigInteger('state_id')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();
            $table->string('zipcode');
            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();

            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('location_id')->references('id')->on('ms_locations');
            $table->foreign('country_id')->references('id')->on('ms_countries');
            $table->foreign('state_id')->references('id')->on('ms_states');
            $table->foreign('city_id')->references('id')->on('ms_cities');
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
        Schema::dropIfExists('organizations');
    }
}
