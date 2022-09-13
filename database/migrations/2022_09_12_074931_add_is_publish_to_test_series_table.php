<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsPublishToTestSeriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('test_series', function (Blueprint $table) {
            $table->tinyInteger('is_publish')->after('validity_status')->default(0)->comment('1=>publish, 0=>not publish');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('test_series', function (Blueprint $table) {
            $table->dropColumn('is_publish');
        });
    }
}
