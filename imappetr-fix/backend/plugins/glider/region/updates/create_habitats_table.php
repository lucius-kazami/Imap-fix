<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class CreateHabitatsTable extends Migration
{
    public function up()
    {
        Schema::dropIfExists('glider_region_habitats_region');
        Schema::dropIfExists('glider_region_genus_habitats');
        Schema::dropIfExists('glider_region_habitats');
        Schema::create('glider_region_habitats', function(Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->string('title');
            $table->text('description');
            $table->smallInteger('type');
            $table->text('coordinates');
            $table->text('main_image');
            $table->text('images');
            $table->timestamps();
        });

        Schema::create('glider_region_genus_habitats', function(Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->integer('genus_id');
            $table->integer('habitat_id');
            $table->primary(['genus_id', 'habitat_id']);
        });


        Schema::create('glider_region_habitats_region', function(Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->integer('habitat_id');
            $table->integer('region_id');
            $table->primary(['region_id', 'habitat_id']);
        });

    }

    public function down()
    {
        Schema::dropIfExists('glider_region_habitats');
        Schema::dropIfExists('glider_region_genus_habitats');
        Schema::dropIfExists('glider_region_habitats_region');
    }
}
