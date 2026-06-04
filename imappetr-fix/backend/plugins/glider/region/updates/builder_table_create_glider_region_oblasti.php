<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateGliderRegionOblasti extends Migration
{
    public function up()
    {
        Schema::create('glider_region_oblasti', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('oblast_id')->unsigned();
            $table->string('oblast_title')->nullable()->default('NULL');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('glider_region_oblasti');
    }
}
