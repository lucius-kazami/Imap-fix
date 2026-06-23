<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableDeleteGliderRegionGenusHabitats extends Migration
{
    public function up()
    {
        Schema::dropIfExists('glider_region_genus_habitats');
    }
    
    public function down()
    {
        Schema::create('glider_region_genus_habitats', function($table)
        {
            $table->engine = 'InnoDB';
            $table->integer('genus_id');
            $table->integer('habitat_id');
            $table->primary(['genus_id','habitat_id']);
        });
    }
}
