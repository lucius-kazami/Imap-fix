<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class createMicroprovideTable extends Migration
{
    public function up()
    {

        if (!Schema::hasTable('glider_region_microprovide')) {
            Schema::create('glider_region_microprovide', function (Blueprint $table) {
                $table->engine = 'InnoDB';
                $table->increments('id');
                $table->integer('user_id');
                $table->string('title');
                $table->longtext('description')->nullable();
                $table->integer('abonents');
                $table->string('provider');
                $table->longtext('web');
                $table->string('color', 20)->nullable()->default('#ffffff');
                $table->timestamps();
            });
        }

    }

    public function down()
    {
        Schema::dropIfExists('glider_region_microprovide');
    }
}
