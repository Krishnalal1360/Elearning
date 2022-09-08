<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPaidTypeToBatchsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('batchs', function (Blueprint $table) {
            $table->decimal('batch_price',9,2)->default(0)->change();
            $table->decimal('batch_discount_price',9,2)->default(0)->after('batch_price');
            $table->integer('paid_type')->default(1)->comment('1=>paid, 0=>free')->after('batch_discount_price');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('batchs', function (Blueprint $table) {
            //
        });
    }
}
