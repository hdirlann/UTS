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
        Schema::create(table:'t_transaksiharian', callback: function (Blueprint $table) :void {
            $table ->id();
            $table ->foreignID(column:'STOCK_CODE');
            $table ->date(column:'DATE_TRANSACTION')->nullable();
            $table ->integer(column:'OPEN')->nullable();
            $table ->integer(column:'HIGH')->nullable();
            $table ->integer(column:'LOW')->nullable();
            $table ->integer(column:'CLOSE')->nullable();
            $table ->integer(column:'CHANGE')->nullable();
            $table ->integer(column:'VOLUME')->nullable();
            $table ->integer(column:'VALUE')->nullable();
            $table ->integer(column:'FREQUENCY')->nullable();
            $table->timestamps();
            
           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_transaksiharian');
    }
};
    