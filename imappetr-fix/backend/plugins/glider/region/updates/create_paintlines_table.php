<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class CreatePaintlinesTable extends Migration
{
    public function up()
    {

        if (!Schema::hasTable('glider_region_paintlines')) {
            Schema::create('glider_region_paintlines', function (Blueprint $table) {
                $table->engine = 'InnoDB';
                $table->increments('id');
                $table->string('title');
                $table->longtext('description')->nullable();
                $table->longtext('line');
                $table->timestamps();
            });
        }

    }

    public function down()
    {
        Schema::dropIfExists('glider_region_paintlines');
    }
}
