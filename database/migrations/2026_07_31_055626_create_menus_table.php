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
        Schema::create('MENU', function (Blueprint $table) {
            $table->string('MENU_ID',3)->primary();
            $table->string('ID_LEVEL',3);
            $table->string('MENU_NAME',300);
            $table->string('MENU_LINK',300)->nullable();
            $table->string('MENU_ICON',300)->nullable();
            $table->string('PARENT_ID',30)->nullable();
            $table->string('CREATE_BY',30)->nullable();
            $table->date('CREATE_DATE')->nullable();
            $table->char('DELETE_MARK',1)->default('0');
            $table->string('UPDATE_BY',30)->nullable();
            $table->date('UPDATE_DATE')->nullable();
            $table->foreign('ID_LEVEL')
                ->references('ID_LEVEL')
                ->on('MENU_LEVEL');
                });
            }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('MENU');
    }
};
