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
        Schema::create('flats', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('house_id');
            $table->unsignedBigInteger('client_id')->nullable();
            $table->string('title');
            $table->string('slug');
            $table->string('elc_metter_number')->nullable();
            $table->string('service_charge')->nullable();
            $table->dateTime('booking_date')->nullable();
            $table->float('gas_bill')->nullable();
            $table->float('electricty_bill')->nullable();
            $table->float('water_bill')->nullable();
            $table->float('parking_bill')->nullable();
            $table->float('amount')->nullable();
            $table->text('description')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->foreign('house_id')->references('id')->on('houses');
            $table->foreign('client_id')->references('id')->on('clients');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flats');
    }
};
