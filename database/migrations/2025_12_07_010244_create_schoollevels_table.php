<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schoollevels', function (Blueprint $table) {
            $table->id();

            $table->foreignId('schooldata_id')
                  ->constrained('schooldatas')
                  ->cascadeOnDelete();

            $table->string('level', 50);

            $table->unsignedSmallInteger('actual_classrooms')->nullable();
            $table->unsignedSmallInteger('enrollment')->nullable();
            $table->unsignedSmallInteger('actual_classes')->nullable();
            $table->unsignedSmallInteger('class_size')->nullable();

            // ensure this exists because seeders/controllers expect it
            $table->unsignedSmallInteger('max_classes')->nullable();

            $table->unsignedSmallInteger('actual_teachers')->nullable();
            $table->unsignedSmallInteger('required_teachers')->nullable();

            $table->integer('excess_teachers')->nullable();
            $table->integer('teacher_shortage')->nullable();

            $table->text('remarks')->nullable();

            $table->unique(['schooldata_id', 'level']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schoollevels');
    }
};
