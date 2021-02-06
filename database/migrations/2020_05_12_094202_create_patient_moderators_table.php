<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePatientModeratorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('patient_moderators', function (Blueprint $table) {
            $table->id();
            $table->integer('patient_id')->unsigned()->nullable();
            $table->integer('moderator_id')->unsigned()->nullable();

            $table->timestamp('datetime')->nullable();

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
        Schema::dropIfExists('patient_moderators');
    }
}
