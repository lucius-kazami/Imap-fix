<?php namespace Glider\Region\Updates;

use Glider\Region\Models\Page;
use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

class CreatePagesTable extends Migration
{
    public function up()
    {
        Schema::create('glider_region_pages', function(Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('id');
            $table->string('title');
            $table->text('description');
            $table->timestamps();
        });
        $arr = ['title' => 'О проекте'];
        Page::create($arr);
        $arr = ['title' => 'Контакты'];
        Page::create($arr);
        $arr = ['title' => 'Как пользоваться'];
        Page::create($arr);
    }

    public function down()
    {
        Schema::dropIfExists('glider_region_pages');
    }
}
