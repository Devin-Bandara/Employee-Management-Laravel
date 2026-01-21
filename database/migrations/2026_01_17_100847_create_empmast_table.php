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
        Schema::create('empmast', function (Blueprint $table) {
            $table->id('EMPSNO');
            $table->integer('EMPEMP')->unique();
            $table->string('EMPNAM', 25);
            $table->decimal('EMPBAL', 10, 2);
            $table->unsignedBigInteger('EMPDEPSNO');
            $table->date('EMPDOB');
            $table->string('EMPMOF', 1);
            $table->string('EMPACTYN', 1)->default('Y');
            $table->foreign('EMPDEPSNO')
                  ->references('SYSSNO')
                  ->on('sysmast');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empmast');
    }
};
