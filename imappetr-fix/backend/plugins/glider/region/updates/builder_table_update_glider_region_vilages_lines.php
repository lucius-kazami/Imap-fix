<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateGliderRegionVilagesLines extends Migration
{
    public function up()
    {
        Schema::table('glider_region_vilages_lines', function($table)
        {
            $table->text('history')->nullable()->default('NULL')->change();
            $table->text('toponimika')->nullable()->default('NULL')->change();
        });
    }
    
    public function down()
    {
        Schema::table('glider_region_vilages_lines', function($table)
        {
            $table->text('history')->nullable(false)->default(null)->change();
            $table->text('toponimika')->nullable(false)->default(null)->change();
        });
    }
}
