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
        Schema::connection('profiles_db')->create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('nickname');
            $table->foreignIdFor(\App\Models\User::class);
            $table->string('avatar')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('profiles_db')->dropIfExists('user_profiles');
    }
};
