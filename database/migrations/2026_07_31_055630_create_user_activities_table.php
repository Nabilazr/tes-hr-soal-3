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
        Schema::create('USER_ACTIVITY', function (Blueprint $table) {
            $table->increments('NO_ACTIVITY');

            $table->string('ID_USER',30);

            $table->string('DISKRIPSI',300);

            $table->string('STATUS',30)->nullable();

            $table->string('MENU_ID',3)->nullable();

            $table->char('DELETE_MARK',1)->default('0');

            $table->string('CREATE_BY',30)->nullable();

            $table->timestamp('CREATE_DATE')->nullable();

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
        Schema::dropIfExists('USER_ACTIVITY');
    }
};
