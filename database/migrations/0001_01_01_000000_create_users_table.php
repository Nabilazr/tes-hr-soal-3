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
        Schema::create('USER', function (Blueprint $table) {
            $table->string('ID_USER', 30)->primary();
            $table->string('NAMA_USER', 60);
            $table->string('USERNAME', 60)->unique();
            $table->string('PASSWORD');
            $table->string('EMAIL', 60)->nullable();
            $table->string('NO_HP', 30)->nullable();
            $table->string('WA', 30)->nullable();
            $table->string('PIN', 30)->nullable();
            $table->string('ID_JENIS_USER', 3)->nullable();
            $table->string('STATUS_USER', 3)->default('1');
            $table->char('DELETE_MARK',1)->default('0');
            $table->string('CREATE_BY',30)->nullable();
            $table->timestamp('CREATE_DATE')->nullable();
            $table->string('UPDATE_BY',30)->nullable();
            $table->timestamp('UPDATE_DATE')->nullable();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('USER');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
