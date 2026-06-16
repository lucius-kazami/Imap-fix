<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class UpdateRegionsTable extends Migration
{
    public function up()
    {
        Schema::table('glider_region_regions', function(Blueprint $table) {
            $table->longText('comment')->nullable();
            $table->float('budjet')->nullable();
        });
    }

    public function down()
    {
        Schema::table('glider_region_regions', function(Blueprint $table) {
            $table->dropColumn('comment');
            $table->dropColumn('budjet');
        });
    }
}
