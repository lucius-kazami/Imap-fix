<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class CreatePersonsTable extends Migration
{
    public function up()
    {
        Schema::dropIfExists('glider_region_persons');
        Schema::dropIfExists('glider_region_person_vilage');
        Schema::create('glider_region_persons', function(Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->string('fio');
            $table->integer('categoryofperson_id');
            $table->text('main_image');
            $table->date('date_of_birth');
            $table->text('description');
            $table->text('images');
            $table->timestamps();
        });
        Schema::create('glider_region_person_vilage', function (Blueprint $table){
            $table->engine = 'InnoDB';
            $table->integer('person_id');
            $table->integer('vilage_id');
            $table->primary(['person_id', 'vilage_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('glider_region_persons');
        Schema::dropIfExists('glider_region_person_vilage');
    }
}
