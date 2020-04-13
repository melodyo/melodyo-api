<?php

use App\Enums\Report\ReportTypeEnum;
use App\Enums\Report\ReportStatusEnum;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->integer('reportable_id')->index();
            $table->string('reportable_type')->index();
            $table->enum('type', ReportTypeEnum::values());
            $table->enum('status', ReportStatusEnum::values())->default(ReportStatusEnum::NEW);
            $table->timestamps();

            $table->unique(['user_id', 'likeable_id', 'likeable_type']);

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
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
        Schema::dropIfExists('reports');
    }
}
