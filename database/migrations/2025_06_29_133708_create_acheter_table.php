<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAcheterTable extends Migration
{
    public function up()
    {
        Schema::create('acheter', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_client');
            $table->unsignedBigInteger('id_med');
            $table->timestamps();

            $table->foreign('id_client')->references('id_client')->on('clients')->onDelete('cascade');
            $table->foreign('id_med')->references('id_med')->on('medicaments')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('acheter');
    }
}

