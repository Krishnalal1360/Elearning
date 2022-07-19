<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateRemoveColumnTradeTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('trade_types', function (Blueprint $table) {
            $table->dropForeign('trade_types_class_type_id_foreign');
            $table->dropColumn('class_type_id');
            $table->dropForeign('trade_types_degree_type_id_foreign');
            $table->dropColumn('degree_type_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
