<?php

use App\Enums\Widget\WidgetTypeEnum;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateWidgetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('widgets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id');
            $table->string('title');
            $table->enum('type', WidgetTypeEnum::values());
            $table->string('style');
            $table->string('query');
            $table->string('link');
            $table->tinyInteger('order');
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['page_id', 'order']);

            $table->foreign('page_id')
                ->references('id')
                ->on('pages')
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
        Schema::dropIfExists('widgets');
    }
}
