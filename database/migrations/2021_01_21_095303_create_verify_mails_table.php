<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use App\Enums\VerifyMail\VerifyMailTypeEnum;
use Illuminate\Database\Migrations\Migration;

class CreateVerifyMailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('verify_mails', function (Blueprint $table) {
            $table->id();
            $table->string('email')->index();
            $table->unsignedInteger('code');
            $table->string('hash')->unique()->nullable();
            $table->enum('type', VerifyMailTypeEnum::values());
            $table->timestamp('expired_at');
            $table->timestamps();

            $table->unique(['email', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('verify_mails');
    }
}
