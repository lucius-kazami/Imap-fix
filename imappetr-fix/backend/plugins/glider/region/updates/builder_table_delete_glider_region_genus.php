<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableDeleteGliderRegionGenus extends Migration
{
    public function up()
    {
        Schema::dropIfExists('glider_region_genus');
    }
    
    public function down()
    {
        Schema::create('glider_region_genus', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('categoryofgenus_id');
            $table->string('title', 191);
            $table->string('title_lat', 191);
            $table->text('description');
            $table->smallInteger('type');
            $table->text('habitat');
            $table->string('link', 191);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
}
