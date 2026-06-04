<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableDeleteGliderRegionHabitats extends Migration
{
    public function up()
    {
        Schema::dropIfExists('glider_region_habitats');
    }
    
    public function down()
    {
        Schema::create('glider_region_habitats', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('title', 191);
            $table->text('description');
            $table->smallInteger('type');
            $table->text('coordinates');
            $table->text('main_image');
            $table->text('images');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
}
