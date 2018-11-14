<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class FirsttimeSetUp extends Migration {

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() {
        Schema::create('newspaper', function($table) {
            $table->increments('id');
            $table->integer('no_of_pages');
            $table->date('date');
            $table->datetime('publishing_time');
            $table->boolean('status');
            $table->timestamps();
        });
        //
        Schema::create('newspaperpage', function($table) {
            $table->increments('id');
            $table->integer('page_no');
            $table->integer('newspaper_id')->unsigned();
            $table->datetime('file_name');
            $table->boolean('status');
            $table->timestamps();
            $table->foreign('newspaper_id')->references('id')->on('newspaper');
        });

        Schema::create('news', function($table) {
            $table->increments('id');
            $table->integer('newspage_id')->unsigned();
            $table->text('coordinates');
            $table->foreign('newspage_id')->references('id')->on('newspaperpage');
            $table->timestamps();
        });
        Schema::create('options', function($table) {
            $table->bigIncrements('id');
            $table->text('option_name');
            $table->text('option_value');
            $table->text('autoload')->default('yes');
            $table->timestamps();
        });
        Schema::create('usermeta', function($table) {
            $table->increments('id');
            $table->text('first_name')->unsigned();
            $table->text('last_name');
            $table->text('avtar_name');
            //Need to figure out exact content of default Laravel user table
            $table->foreign('id')->references('id')->on('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() {
        Schema::drop('news');
        Schema::drop('newspaperpage');
        Schema::drop('newspaper');
        Schema::drop('setting');
        Schema::drop('usermeta');
    }

}
