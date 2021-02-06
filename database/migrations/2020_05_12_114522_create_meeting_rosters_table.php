<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMeetingRostersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('meeting_rosters', function (Blueprint $table) {
            $table->id();
            $table->integer('moderator_id')->unsigned()->nullable();
            $table->string('title', 255)->nullable();
            $table->timestamp('datetime')->nullable();
            $table->text('description')->nullable();
            $table->boolean('status')->nullable()->default(0);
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
        Schema::dropIfExists('meeting_rosters');
    }
}
