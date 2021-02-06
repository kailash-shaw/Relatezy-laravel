<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateModeratorMastersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('moderator_masters', function (Blueprint $table) {
            $table->id();
            $table->string('name',50)->nullable();
            $table->string('email',100)->unique();
            $table->string('password');
            $table->string('email2');
            $table->string('phone1');
            $table->string('phone2');
            $table->string('bio');
            $table->string('pic');
            $table->string('date_added');
            $table->string('last_signedin_date');
            $table->boolean('status')->default(0);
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
        Schema::dropIfExists('moderator_masters');
    }
}
