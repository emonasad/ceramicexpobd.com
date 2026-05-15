<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServiceePagesTable extends Migration
{
    public function up()
    {
        Schema::create('servicee_pages', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            $table->longText('description');
            $table->string('banner_image')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
