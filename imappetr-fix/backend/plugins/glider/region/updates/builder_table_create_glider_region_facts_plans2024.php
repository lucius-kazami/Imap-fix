<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateGliderRegionFactsPlans2024 extends Migration
{
    public function up()
    {
        Schema::create('glider_region_facts_plans2024', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('vilage_id')->nullable();
            $table->integer('plan_id')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('glider_region_facts_plans2024');
    }
}
