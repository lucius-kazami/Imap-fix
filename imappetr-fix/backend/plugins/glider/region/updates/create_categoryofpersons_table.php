<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class CreateCategoryofpeopleTable extends Migration
{
    public function up()
    {
        Schema::dropIfExists('glider_region_categoryofpersons');
        Schema::create('glider_region_categoryofpersons', function(Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->string('title');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('glider_region_categoryofpersons');
    }
}
