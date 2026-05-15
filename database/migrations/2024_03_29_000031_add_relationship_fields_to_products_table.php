<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToProductsTable extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id')->nullable();
            $table->foreign('category_id', 'category_fk_9598111')->references('id')->on('product_categories');
            $table->unsignedBigInteger('sub_category_id')->nullable();
            $table->foreign('sub_category_id', 'sub_category_fk_9598112')->references('id')->on('sub_categories');
            $table->unsignedBigInteger('child_category_id')->nullable();
            $table->foreign('child_category_id', 'child_category_fk_9598113')->references('id')->on('child_categories');
        });
    }
}
