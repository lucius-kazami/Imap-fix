<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class updateRegionPaintlinesTable extends Migration
{
    public function up()
    {
        Schema::table('glider_region_paintlines', function($table)
        {
            $table->string('color', 20)->nullable()->default('#ffffff');
        });
    }
    
    public function down()
    {
        Schema::table('glider_region_paintlines', function($table)
        {
            $table->dropColumn('color');
        });
    }
}