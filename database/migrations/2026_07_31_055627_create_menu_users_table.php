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
        Schema::create('MENU_USER', function (Blueprint $table) {
            $table->increments('NO_SETTING');

            $table->string('ID_USER',30);

            $table->string('MENU_ID',3);

            $table->timestamp('CREATE_DATE')->nullable();

            $table->string('CREATE_TIME',30)->nullable();

            $table->char('DELETE_MARK',1)->default('0');

            $table->string('UPDATE_BY',30)->nullable();

            $table->timestamp('UPDATE_DATE')->nullable();

            $table->foreign('ID_USER')
                ->references('ID_USER')
                ->on('USER');

            $table->foreign('MENU_ID')
                ->references('MENU_ID')
                ->on('MENU');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('MENU_USER');
    }
};
