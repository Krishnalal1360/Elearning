<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentdevicetokensTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('studentdevicetokens', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id')->unsigned();
            $table->string('device_type', 50)->nullable(true);
            $table->string('device_token', 255)->nullable(true);
            $table->tinyInteger('login_status')->default('1')->comment('1=>"Yes",0=>"No"');
            $table->tinyInteger('is_active')->default('1')->comment('1=>"Yes",0=>"No"');
           
            $table->dateTime('deleted_at')->nullable(true);
          

            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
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
        Schema::dropIfExists('studentdevicetokens');
    }
}
