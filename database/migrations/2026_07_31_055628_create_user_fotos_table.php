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
        Schema::create('USER_FOTO', function (Blueprint $table) {
            $table->increments('NO_FOTO');

            $table->string('ID_USER',30);

            $table->string('FOTO',200);

            $table->string('CREATE_BY',30)->nullable();

            $table->timestamp('CREATE_DATE')->nullable();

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
        Schema::dropIfExists('USER_FOTO');
    }
};
