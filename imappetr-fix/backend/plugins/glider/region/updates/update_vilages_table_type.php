<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class updateVilagesTableType extends Migration
{
    public function up()
    {
        Schema::table('glider_region_vilages', function(Blueprint $table) {
            $table->string('type')->nullable();
        });
    }

    public function down()
    {
        Schema::table('glider_region_vilages', function(Blueprint $table) {
            $table->dropColumn('type');
        });
    }
}
