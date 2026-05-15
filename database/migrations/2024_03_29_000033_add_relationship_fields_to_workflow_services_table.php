<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToWorkflowServicesTable extends Migration
{
    public function up()
    {
        Schema::table('workflow_services', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id')->nullable();
            $table->foreign('category_id', 'category_fk_9641872')->references('id')->on('workflow_categories');
        });
    }
}
