<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTestSeriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('test_series', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('category_id')->unsigned();
            $table->foreign('category_id')->references('id')->on('categorys')->onDelete('cascade');
            $table->string('test_series_name')->nullable();
            $table->string('test_series_image')->nullable();
            $table->text('test_series_description');
            $table->date('validity');
            $table->tinyInteger('is_active')->default(1)->comment('1->active, 0->inactive');
            $table->tinyInteger('paid_type')->default(1)->comment('1->paid, 0->free');
            $table->decimal('test_series_price',9,2);
            $table->decimal('test_series_discount_price',9,2);
            $table->bigInteger('no_of_test')->default(0);
            $table->bigInteger('max_test_attempt')->default(0);
            $table->tinyInteger('validity_status')->default(1)->comment('1->active, 0->inactive');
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
        Schema::dropIfExists('test_series');
    }
}
