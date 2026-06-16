<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class CreateVilagesTable extends Migration
{
    public function up()
    {

        Schema::create('glider_region_vilages', function(Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->string('name');
            $table->integer('region_id');
            $table->string('coordinate');
            $table->text('history');
            $table->text('toponimika');
            $table->text('images')->nullable();
            $table->timestamps();

        });
    }

    public function down()
    {
        Schema::dropIfExists('glider_region_vilages');
    }
}
