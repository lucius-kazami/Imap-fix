<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableDeleteGliderRegionCategoryOfGenuses extends Migration
{
    public function up()
    {
        Schema::dropIfExists('glider_region_category_of_genuses');
    }
    
    public function down()
    {
        Schema::create('glider_region_category_of_genuses', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('title', 191);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
}
