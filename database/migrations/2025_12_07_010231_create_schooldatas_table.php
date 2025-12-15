<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schooldatas', function (Blueprint $table) {
            $table->id();
            $table->string('school', 150);
            $table->string('school_year', 20);
            $table->string('school_head', 150)->nullable();
            $table->unsignedTinyInteger('no_of_shift')->nullable();
            $table->unsignedSmallInteger('total_classrooms')->nullable();
            $table->unique(['school', 'school_year']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schooldatas');
    }
};
