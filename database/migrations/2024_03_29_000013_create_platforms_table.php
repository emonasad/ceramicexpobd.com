<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlatformsTable extends Migration
{
    public function up()
    {
        Schema::create('platforms', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title');
            $table->longText('intro_text')->nullable();
            $table->string('phone');
            $table->string('extra_phone')->nullable();
            $table->string('email');
            $table->longText('address');
            $table->string('facebook_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->longText('map')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
