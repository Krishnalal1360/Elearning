<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveColumnToSitePaymentTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('site_payment_types', function (Blueprint $table) {
            $table->dropColumn('monthly');
            $table->dropColumn('half_yearly');
            $table->dropColumn('annual');
            $table->string('slug')->after('name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('site_payment_types', function (Blueprint $table) {
            //
        });
    }
}
