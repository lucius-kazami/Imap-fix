<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class CreateGeneraTable extends Migration
{
    public function up()
    {
        Schema::dropIfExists('glider_region_genus');
        Schema::create('glider_region_genus', function(Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->integer('categoryofgenus_id');
            $table->string('title');
            $table->string('title_lat');
            $table->text('description');
            $table->smallInteger('type');
            $table->text('habitat');
            $table->string('link');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('glider_region_genus');
    }
}
