<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBatchsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('batchs', function (Blueprint $table) {
            $table->id();
            $table->string('batch_name');
            $table->text('batch_desc');
            $table->integer('cat_id');
            $table->string('batch_iamge');
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('batch_price',9,2);
            $table->tinyInteger('is_active')->default(1)->comment('1->active, 0->inactive');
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
        Schema::dropIfExists('batchs');
    }
}
