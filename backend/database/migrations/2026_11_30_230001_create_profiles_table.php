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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users');
            $table->enum('address', ['Hama', 'Damascus','Tartous','Latakkia','Homs','Daraa','Swedaa','Raqqa','Aleppo','Der_Ezzor','Al_Hasaka','Idleb','Qunaitera'])->default('Damascus');
            $table->date('date_of_birth')->nullable();
            $table->string('avatar')->nullable();//image
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
