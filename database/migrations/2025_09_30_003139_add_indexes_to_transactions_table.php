<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexesToTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->index('product_id');
            $table->index('transaction_date');
            $table->index('created_by');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->index('supplier_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex(['product_id']);
            $table->dropIndex(['transaction_date']);
            $table->dropIndex(['created_by']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['supplier_id']);
        });
    }
}
