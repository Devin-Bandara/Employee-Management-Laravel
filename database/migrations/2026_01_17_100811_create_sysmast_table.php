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
        Schema::create('sysmast', function (Blueprint $table) {
            $table->id('SYSSNO');
            $table->integer('SYSRTP');
            $table->string('SYSRNO', 6);
            $table->string('SYSDES', 20);
            $table->unique(['SYSRTP', 'SYSRNO']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sysmast');
    }
};
