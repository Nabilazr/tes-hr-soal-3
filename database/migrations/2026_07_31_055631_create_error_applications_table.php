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
        Schema::create('I_ERROR_APPLICATION', function (Blueprint $table) {
            $table->increments('ERROR_ID');
            $table->string('ID_USER',30)->nullable();
            $table->string('ERROR_DATE',30)->nullable();
            $table->string('MODULE',100)->nullable();
            $table->string('CONTROLLER',200)->nullable();
            $table->string('FUNCTION',200)->nullable();
            $table->string('ERROR_LINE',30)->nullable();
            $table->string('ERROR_MESSAGE',1000)->nullable();
            $table->string('STATUS',30)->nullable();
            $table->string('PARAM',300)->nullable();
            $table->string('CREATE_DATE',30)->nullable();
            $table->string('CREATE_TIME',30)->nullable();
            $table->char('DELETE_MARK',1)->default('0');
            $table->string('UPDATE_BY',30)->nullable();
            $table->timestamp('UPDATE_DATE')->nullable();
            $table->foreign('ID_USER')
                ->references('ID_USER')
                ->on('USER');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('I_ERROR_APPLICATION');
    }
};
