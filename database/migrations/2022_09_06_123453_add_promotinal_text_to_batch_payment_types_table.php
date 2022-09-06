<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPromotinalTextToBatchPaymentTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('batch_payment_types', function (Blueprint $table) {
            $table->string('monthly_promotional_text')->after('monthly')->nullable();
            $table->string('half_yearly_promotional_text')->after('half_yearly')->nullable();
            $table->string('yearly_promotional_text')->after('yearly')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('batch_payment_types', function (Blueprint $table) {
            $table->dropColumn('monthly_promotional_text');
            $table->dropColumn('half_yearly_promotional_text');
            $table->dropColumn('yearly_promotional_text');
        });
    }
}
