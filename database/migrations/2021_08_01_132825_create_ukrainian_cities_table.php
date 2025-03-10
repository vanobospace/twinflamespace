<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUkrainianCitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ukrainian_cities', function (Blueprint $table) {
            $table->id();
            $table->string('Ref')->nullable();
            $table->string('SettlementType')->nullable();
            $table->double('Latitude')->nullable();
            $table->double('Longitude')->nullable();
            $table->string('Description')->nullable();
            $table->string('DescriptionRu')->nullable();
            $table->string('SettlementTypeDescription')->nullable();
            $table->string('SettlementTypeDescriptionRu')->nullable();
            $table->string('Region')->nullable();
            $table->string('RegionsDescription')->nullable();
            $table->string('RegionsDescriptionRu')->nullable();
            $table->string('Area')->nullable();
            $table->string('AreaDescription')->nullable();
            $table->string('AreaDescriptionRu')->nullable();
            $table->string('Index1')->nullable();
            $table->string('Index2')->nullable();
            $table->string('IndexCOATSU1')->nullable();
            $table->string('Delivery1')->nullable();
            $table->string('Delivery2')->nullable();
            $table->string('Delivery3')->nullable();
            $table->string('Delivery4')->nullable();
            $table->string('Delivery5')->nullable();
            $table->string('Delivery6')->nullable();
            $table->string('Delivery7')->nullable();
            $table->boolean('SpecialCashCheck')->nullable();
            $table->string('Warehouse')->nullable();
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
        Schema::dropIfExists('ukrainian_cities');
    }
}
