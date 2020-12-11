<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use App\Enums\Scrapper\ScrapperSourceEnum;
use App\Enums\Scrapper\ScrapperStatusEnum;
use Illuminate\Database\Migrations\Migration;

class CreateScrappersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('scrappers', function (Blueprint $table) {
            $table->id();
            $table->morphs('scrapperable');
            $table->string('url');
            $table->enum('source', ScrapperSourceEnum::values());
            $table->enum('status', ScrapperStatusEnum::values());
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('scrappers');
    }
}
