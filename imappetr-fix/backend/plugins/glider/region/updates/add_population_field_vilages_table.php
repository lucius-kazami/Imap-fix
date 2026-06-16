<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class CreateVilagesTable2 extends Migration
{
    public function up()
    {

        Schema::table('glider_region_vilages', function(Blueprint $table) {
            $table->integer('population')->nullable();

        });
    }

    public function down()
    {
    }
}
