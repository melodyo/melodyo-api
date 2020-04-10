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
            $table->bigIncrements('id');
            $table->unsignedInteger('album_id')->nullable();
            $table->foreign('album_id')->references('id')
                ->on('albums')->onUpdate('cascade')->onDelete('cascade');
            $table->string('title');
            $table->integer('track_number');
            $table->string('length')->nullable();
            $table->string('size')->nullable();
            $table->string('path', 256)->nullable();
            $table->string('disk')->nullable();
            $table->boolean('status')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('music_tag', function (Blueprint $table) {
            $table->unsignedInteger('tag_id');
            $table->unsignedBigInteger('music_id');
            $table->foreign('tag_id')->references('id')->on('tags')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('music_id')->references('id')->on('musics')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->primary(['tag_id', 'music_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tag_music');
        Schema::dropIfExists('musics');
    }
}
