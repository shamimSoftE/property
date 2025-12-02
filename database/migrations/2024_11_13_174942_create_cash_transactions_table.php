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
        Schema::create('cash_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('cash_tran_id');
            $table->date('date_time');
            $table->string('transaction_type');
            $table->string('transaction_by');
            $table->bigInteger('transaction_id')->nullable();
            $table->bigInteger('account_id')->nullable();
            $table->bigInteger('house_id')->nullable();
            $table->float('amount');
            $table->string('description')->nullable();
            $table->tinyInteger('status')->default(1);

            // $table->foreign('transaction_id')->references('id')->on('transactions');
            // $table->foreign('account_id')->references('id')->on('bank_accounts');
            $table->foreign('house_id')->references('id')->on('houses');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_transactions');
    }
};
