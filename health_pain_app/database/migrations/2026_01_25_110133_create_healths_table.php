<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('healths', function (Blueprint $table) {
            $table->id();
            $table->date('date');                  // Date field
            $table->string('workout');             // Workout field
            $table->float('water');                // Water intake
            $table->text('meals');                 // Meals
            $table->float('sleep');                // Sleep hours
            $table->integer('pain_level');         // Pain level 0-10
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('healths');
    }
};