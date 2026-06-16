<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateGliderRegionVilageAms extends Migration
{
    public function up()
    {
        Schema::table('glider_region_vilage_ams', function($table)
        {
            $table->text('height')->default('5')->change();
        });
    }
    
    public function down()
    {
        Schema::table('glider_region_vilage_ams', function($table)
        {
            $table->text('height')->default(null)->change();
        });
    }
}
