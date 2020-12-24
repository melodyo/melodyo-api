<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMusicPlayListTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('music_play_list', function (Blueprint $table) {
            $table->foreignId('music_id');
            $table->foreignId('play_list_id');

            $table->unique(['music_id', 'play_list_id']);

            $table->foreign('music_id')
                ->references('id')
                ->on('musics')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('play_list_id')
                ->references('id')
                ->on('play_lists')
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
        Schema::dropIfExists('music_play_list');
    }
}
