<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableDeleteGliderRegionMonumentsVilage extends Migration
{
    public function up()
    {
        Schema::dropIfExists('glider_region_monuments_vilage');
    }
    
    public function down()
    {
        Schema::create('glider_region_monuments_vilage', function($table)
        {
            $table->engine = 'InnoDB';
            $table->integer('monument_id');
            $table->integer('vilage_id');
            $table->integer('villages_line_id')->nullable();
            $table->primary(['monument_id','vilage_id']);
        });
    }
}
