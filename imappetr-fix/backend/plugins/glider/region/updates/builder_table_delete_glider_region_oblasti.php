<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableDeleteGliderRegionOblasti extends Migration
{
    public function up()
    {
        Schema::dropIfExists('glider_region_oblasti');
    }
    
    public function down()
    {
        Schema::create('glider_region_oblasti', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('oblast_id')->unsigned();
            $table->string('oblast_title', 191)->nullable()->default('NULL');
        });
    }
}
