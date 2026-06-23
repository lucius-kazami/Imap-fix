<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableDeleteGliderRegionPersonVilage extends Migration
{
    public function up()
    {
        Schema::dropIfExists('glider_region_person_vilage');
    }
    
    public function down()
    {
        Schema::create('glider_region_person_vilage', function($table)
        {
            $table->engine = 'InnoDB';
            $table->integer('person_id');
            $table->integer('vilage_id');
            $table->integer('villages_line_id')->nullable();
            $table->primary(['person_id','vilage_id']);
        });
    }
}
