<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->string('email');
            $table->string('telephone')->nullable();
            $table->string('formation_id');
            $table->string('eglise')->nullable();
            $table->string('date');
            $table->boolean('badge_downloaded')->default(false);
            $table->longText('photo')->nullable(); // data URL base64
            $table->timestamps();

            $table->foreign('formation_id')->references('id')->on('formations')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
