<?php

use App\Enums\Widget\WidgetTypeEnum;
use App\Enums\Widget\WidgetLangEnum;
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
            $table->string('title')->nullable();
            $table->enum('type', WidgetTypeEnum::values());
            $table->string('style')->nullable();
            $table->string('query')->nullable();
            $table->enum('lang', WidgetLangEnum::values())->default(WidgetLangEnum::EN);
            $table->tinyInteger('order');
            $table->timestamps();

            $table->unique(['page_id', 'order', 'lang']);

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
