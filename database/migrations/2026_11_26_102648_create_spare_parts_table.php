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
        Schema::create('spare_parts', function (Blueprint $table) {
            $table->id();
            $table->string('name') ;
            $table->string('sku')->nullable()->unique() ;
            $table->unsignedInteger('quantity')->default(0) ;
            $table->decimal('unit_cost',15,2) ;
            $table->decimal('selling_price',15 , 2 );
            $table->enum('status' , ['active' , 'inactive']) ;
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spare_parts');
    }
};
