<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\Enums\MusicSource\MusicSourceFormatEnum;

class CreateMusicSourcesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('music_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('music_id');
            $table->unsignedInteger('bitrate');
            $table->unsignedInteger('size')->default(0);
            $table->enum('format', MusicSourceFormatEnum::values());
            $table->string('path')->nullable();
            $table->timestamps();

            $table->foreign('music_id')
                ->references('id')
                ->on('musics')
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
        Schema::dropIfExists('music_sources');
    }
}
