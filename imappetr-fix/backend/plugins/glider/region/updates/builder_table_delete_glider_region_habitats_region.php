<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableDeleteGliderRegionHabitatsRegion extends Migration
{
    public function up()
    {
        Schema::dropIfExists('glider_region_habitats_region');
    }
    
    public function down()
    {
        Schema::create('glider_region_habitats_region', function($table)
        {
            $table->engine = 'InnoDB';
            $table->integer('habitat_id');
            $table->integer('region_id');
            $table->primary(['region_id','habitat_id']);
        });
    }
}
