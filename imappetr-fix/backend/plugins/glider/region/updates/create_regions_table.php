<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class CreateRegionsTable extends Migration
{
    public function up()
    {
        Schema::dropIfExists('glider_region_regions');
        Schema::create('glider_region_regions', function(Blueprint $table) {

            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->string('title');
            $table->text('description');
            $table->text('coordinates');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('glider_region_regions');
    }
}
