<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class updateRegionTable extends Migration
{
    public function up()
    {

            Schema::table('glider_region_vilages', function (Blueprint $table) {
                if (!Schema::hasColumn('glider_region_vilages', 'comment')) {
                    $table->longText('comment')->nullable();
                }
                if (!Schema::hasColumn('glider_region_vilages', 'budjet')) {
                    $table->float('budjet')->nullable();
                }
            });
    }

    public function down()
    {
        Schema::table('glider_region_vilages', function(Blueprint $table) {
            $table->dropIfExists('comment');
            $table->dropIfExists('budjet');
        });
    }
}
