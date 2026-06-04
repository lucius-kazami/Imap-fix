<?php
namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class updateRegionVilagesPlans extends Migration
{
    public function up()
    {
        Schema::table('glider_region_vilages_plans', function (Blueprint $table) {
            if (!Schema::hasColumn('glider_region_vilages_plans', 'plan_id_2023')) {
                $table->integer('plan_id_2023')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('glider_region_vilages_plans', function (Blueprint $table) {
            $table->dropIfExists('plan_id_2023');
            $table->dropIfExists('vilage_id_2023');
        });
    }
}
