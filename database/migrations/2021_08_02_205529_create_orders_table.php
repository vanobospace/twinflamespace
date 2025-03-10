<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->nullable();
            $table->integer('user_id')->unsigned()->nullable();
            $table->foreign('user_id')->references('id')->on('users');
            $table->float('total_sum')->nullable();
            $table->float('sale')->nullable();
            $table->float('coupon')->nullable();
            $table->enum('order_status', ['Новый', 'Подтвержден', 'Доставляется', 'Доставлен', 'Отменен','Возврат'])->nullable();
            $table->enum('payment_method', ['Наложенный платеж', 'Перевод на карту', 'Онлайн на сайте'])->nullable();
            $table->text('note')->nullable();
            $table->string('ttn')->nullable();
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
        Schema::dropIfExists('orders');
    }
}
