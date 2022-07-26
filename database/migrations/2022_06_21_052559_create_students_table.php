<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('uname');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('full_name');
            $table->string('email')->unique();
            $table->date('email_verified_at');
            $table->tinyInteger('email_verified')->default(0)->comment('0->not verified, 1->verified');
            $table->string('mobile');
            $table->tinyInteger('mobile_verified')->default(0)->comment('0->not verified, 1->verified');
            $table->string('password')->nullable();
            $table->tinyInteger('status')->default(0)->comment('0->not login, 1->login');
            $table->string('educational_board');
            $table->string('college_name');
            $table->bigInteger('category_id')->default(0);
           // $table->foreign('category_id')->references('id')->on('categorys')->onDelete('cascade');
            $table->integer('batch_id')->default(0);
            $table->unsignedBigInteger('class_type_id');
            $table->foreign('class_type_id')->references('id')->on('class_types')->onDelete('cascade');
            $table->integer('degree_type_id')->default(0);
            $table->integer('trade_type_id')->default(0);
            $table->tinyInteger('isactive')->default(1)->comment('0->Inactive, 1->Active');
            $table->datetime('last_login');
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
        Schema::dropIfExists('students');
    }
}
