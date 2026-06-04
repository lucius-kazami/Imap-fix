<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class CreateTypeProvidersTable extends Migration
{
    public function up()
    {
        Schema::create('glider_region_type_providers', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->string('title');
            $table->timestamps();
        });

        Schema::create('glider_region_vilage_type_provider', function($table)
        {
            $table->integer('vilage_id');
            $table->integer('type_provider_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('glider_region_type_providers');
        Schema::dropIfExists('glider_region_vilage_type_provider');
    }
}
