<?php namespace Glider\Region\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class CreateTypeCommunicationsTable extends Migration
{
    public function up()
    {
        Schema::create('glider_region_type_communications', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->string('title');
            $table->timestamps();
        });

        Schema::table('glider_region_type_providers', function (Blueprint $table) {
            $table->integer('communication_id')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('glider_region_type_communications');
        Schema::table('glider_region_type_providers', function (Blueprint $table) {
            $table->dropColumn('communication_id');
        });
    }
}