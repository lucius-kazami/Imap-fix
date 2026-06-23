<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateGliderRegionVilagePlanStatus extends Migration
{
    public function up()
    {
        Schema::create('glider_region_vilage_plan_status', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('vilage_id');
            $table->integer('plan_id');
            $table->integer('year');
            $table->string('status'); // 'planned' or 'fact'
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->unique(['vilage_id', 'plan_id', 'year'], 'vilage_plan_year_unique');
        });
    }

    public function down()
    {
        Schema::dropIfExists('glider_region_vilage_plan_status');
    }
}