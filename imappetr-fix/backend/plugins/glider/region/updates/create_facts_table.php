<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class CreateFactsTable extends Migration
{
    public function up()
    {

        if (!Schema::hasTable('glider_region_facts_plans')) {
            Schema::create('glider_region_facts_plans', function (Blueprint $table) {
                $table->engine = 'InnoDB';
                $table->increments('id');
                $table->integer('vilage_id')->nullable();
                $table->integer('plan_id')->nullable();
                $table->timestamps();
            });
        }

    }

    public function down()
    {
        Schema::dropIfExists('glider_region_facts_plans');
    }
}
