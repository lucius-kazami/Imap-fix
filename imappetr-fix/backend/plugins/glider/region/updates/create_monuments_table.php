<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class CreateMonumentsTable extends Migration
{
    public function up()
    {
        Schema::dropIfExists('glider_region_monuments');
        Schema::dropIfExists('glider_region_monuments_vilage');
        Schema::create('glider_region_monuments', function(Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->string('title');
            $table->text('description');
            $table->text('coordinates');
            $table->integer('category_of_monuments_id');
            $table->text('image');
            $table->text('images');
            $table->timestamps();
        });


        Schema::create('glider_region_monuments_vilage', function (Blueprint $table){
            $table->engine = 'InnoDB';
            $table->integer('monument_id');
            $table->integer('vilage_id');
            $table->primary(['monument_id', 'vilage_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('glider_region_monuments');
        Schema::dropIfExists('glider_region_monuments_vilage');
    }
}
