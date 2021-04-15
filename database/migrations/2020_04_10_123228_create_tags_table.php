<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTagsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->string('slug')->index();
            $table->string('name_fa')->nullable();
            $table->string('name_en');
            $table->boolean('active')->default(false);
            $table->boolean('popular')->default(false);
            $table->text('description')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['category_id', 'slug']);
            $table->unique(['category_id', 'name_en']);

            $table->foreign('category_id')
                ->references('id')
                ->on('categories')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tags');
    }
}
