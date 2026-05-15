<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOfficeAddressesTable extends Migration
{
    public function up()
    {
        Schema::create('office_addresses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('office_name');
            $table->longText('address');
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
