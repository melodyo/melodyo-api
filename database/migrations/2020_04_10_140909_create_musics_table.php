<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMusicsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('musics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('album_id');
            $table->string('title');
            $table->tinyInteger('number');
            $table->unsignedInteger('duration')->default(0);
            $table->boolean('active')->default(false);
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['album_id', 'title']);
            $table->unique(['album_id', 'number']);

            $table->foreign('album_id')
                ->references('id')
                ->on('albums')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('musics');
    }
}
