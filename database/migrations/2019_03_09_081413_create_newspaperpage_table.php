<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateNewspaperpageTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('newspaperpage', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('page_no');
            $table->bigInteger('newspaper_id')->unsigned();
            $table->foreign('newspaper_id')->references('id')->on('newspaper');
            $table->string('file_name');
            $table->boolean('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('newspaperpage');
    }
}
