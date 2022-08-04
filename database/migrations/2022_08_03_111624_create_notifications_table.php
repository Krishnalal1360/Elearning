<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unsigned();
            $table->foreign('user_id')->references('id')->on('students')->onDelete('cascade');
            $table->text('message')->nullable();
            $table->tinyInteger('type')->default(0)->comment("1 = Customer Registraion, 2 = Subscription Successful, 3 = Renewal Reminder");
            $table->tinyInteger('read_status')->default(0)->comment("0 = Unread, 1 = Read");
            $table->timestamp('read_time')->nullable();
            $table->tinyInteger('read_on')->default(0)->comment("1 = App, 2 = Web");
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
        Schema::dropIfExists('notifications');
    }
}
