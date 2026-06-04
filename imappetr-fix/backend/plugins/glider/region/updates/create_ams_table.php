<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class CreateAmsTable extends Migration
{
    public function up()
    {

        if (!Schema::hasTable('glider_region_ams')) {
            Schema::create('glider_region_ams', function (Blueprint $table) {
                $table->engine = 'InnoDB';
                $table->increments('id');
                $table->string('title');
                $table->timestamps();
            });
        }

    }

    public function down()
    {
        Schema::dropIfExists('glider_region_ams');
    }
}
