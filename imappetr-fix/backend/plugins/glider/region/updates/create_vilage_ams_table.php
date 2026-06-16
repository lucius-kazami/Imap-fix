<?php namespace Glider\Region\Updates;

use Glider\Region\Models\Page;
use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class CreateVilageAmsTable extends Migration
{
    public function up()
    {

        if (!Schema::hasTable('glider_region_vilage_ams')) {
            Schema::create('glider_region_vilage_ams', function (Blueprint $table) {
                $table->engine = 'InnoDB';
                $table->increments('id');
                $table->string('vilage_id');
                $table->text('ams_id');
                $table->float('height');
                $table->timestamps();
            });
        }

    }

    public function down()
    {
        Schema::dropIfExists('glider_region_vilage_ams');
    }
}
