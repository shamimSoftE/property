<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('client_payments', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_id')->nullable();
            $table->date('date_time');
            $table->string('transaction_type')->nullable();
            $table->string('transaction_by');
            $table->unsignedBigInteger('account_id')->nullable();
            $table->unsignedBigInteger('house_id')->nullable();
            $table->unsignedBigInteger('flat_id')->nullable();
            $table->unsignedBigInteger('client_id')->nullable();
            $table->unsignedBigInteger('month_id')->nullable();
            $table->float('pay_amount')->nullable();
            $table->float('paid_amount')->nullable();
            $table->float('due_amount')->nullable();
            $table->float('total_amount')->nullable();
            $table->string('description')->nullable();
            $table->tinyInteger('status')->default(1);

            $table->foreign('account_id')->references('id')->on('bank_accounts');
            $table->foreign('house_id')->references('id')->on('houses');
            $table->foreign('flat_id')->references('id')->on('flats');
            $table->foreign('client_id')->references('id')->on('clients');
            $table->foreign('month_id')->references('id')->on('months');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_payments');
    }
};
