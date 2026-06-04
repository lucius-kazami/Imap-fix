<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class CreateVilagesLineTable extends Migration
{
    public function up()
    {

        Schema::create('glider_region_vilages_lines', function(Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->string('name');
            $table->integer('region_id');
            $table->longText('coordinate');
            $table->string('color', 20)->nullable()->default('#ffffff');
            $table->text('history');
            $table->text('toponimika');
            $table->longText('comment')->nullable();
            $table->integer("population")->nullable();
            $table->longText('kato', 9)->nullable();
            $table->double('budjet', 8,2)->nullable();
            $table->integer("user_id")->nullable();
            $table->string("user_name")->nullable();
            $table->text('images')->nullable();
            $table->timestamps();

        });
    }

    public function down()
    {
        Schema::dropIfExists('glider_region_vilages_lines');
    }
}
