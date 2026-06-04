<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableDeleteGliderRegionMonuments extends Migration
{
    public function up()
    {
        Schema::dropIfExists('glider_region_monuments');
    }
    
    public function down()
    {
        Schema::create('glider_region_monuments', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('title', 191);
            $table->text('description');
            $table->text('coordinates');
            $table->integer('category_of_monuments_id');
            $table->text('image');
            $table->text('images');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
}
