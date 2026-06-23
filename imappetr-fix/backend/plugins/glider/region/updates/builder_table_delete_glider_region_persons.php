<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableDeleteGliderRegionPersons extends Migration
{
    public function up()
    {
        Schema::dropIfExists('glider_region_persons');
    }
    
    public function down()
    {
        Schema::create('glider_region_persons', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('fio', 191);
            $table->integer('categoryofperson_id');
            $table->text('main_image');
            $table->date('date_of_birth');
            $table->text('description');
            $table->text('images');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
}
