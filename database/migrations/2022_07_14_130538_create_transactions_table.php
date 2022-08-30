<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id')->unsigned();
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->unsignedBigInteger('category_id')->unsigned();
            $table->foreign('category_id')->references('id')->on('categorys')->onDelete('cascade');
            $table->integer('paid_type')->default(0)->comment('1=>paid, 0=>free');
            $table->decimal('paid_amount',9,2);
            $table->string('transaction_id');
            $table->date('paid_date');
            $table->date('expiry_date');
            $table->tinyInteger('product_type')->default(0)->comment('1->batch, 2->test series');
            $table->bigInteger('batch_id')->default(0);
            $table->bigInteger('test_series_id')->default(0);
            $table->tinyInteger('is_validity')->default(1)->comment('1->active, 0->inactive');
            $table->tinyInteger('subscription_type')->default(0)->comment('1->monthly, 2->half yearly, 3->annual');
            $table->tinyInteger('subscription_mode')->default(0)->comment('1->live, 2->live+video, 3->video');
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
        Schema::dropIfExists('transactions');
    }
}
