<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAlbumsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('albums', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->nullable();
            $table->string('name_en');
            $table->string('name_fa')->nullable();
            $table->string('subtitle')->nullable();
            $table->unsignedSmallInteger('star')->default(0);
            $table->time('length')->nullable();
            $table->boolean('status')->default(false);
            $table->text('description')->nullable();
            $table->date('released_at')->nullable();
            $table->string('cover')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('album_artist', function (Blueprint $table) {
            $table->unsignedBigInteger('album_id');
            $table->unsignedBigInteger('artist_id');

            $table->foreign('album_id')
                ->references('id')
                ->on('albums')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('artist_id')
                ->references('id')
                ->on('artists')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->primary(['album_id', 'artist_id']);
        });

        Schema::create('album_tag', function (Blueprint $table) {
            $table->unsignedBigInteger('tag_id');
            $table->unsignedBigInteger('album_id');

            $table->foreign('tag_id')
                ->references('id')
                ->on('tags')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('album_id')
                ->references('id')
                ->on('albums')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->primary(['tag_id', 'album_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tag_album');
        Schema::dropIfExists('album_artist');
        Schema::dropIfExists('albums');
    }
}
