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
        Schema::create('terms', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->foreignId('generation_id')->constrained('generations')->onDelete('cascade');
    $table->timestamps();
});
Schema::create('add_class_to_terms', function (Blueprint $table) {
    $table->id();
    $table->foreignId('term_id')->constrained('terms')->onDelete('cascade');
    $table->foreignId('class_id')->constrained('school_classes')->onDelete('cascade');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // add_class_to_terms is created inside up(), so it must be dropped too
        Schema::dropIfExists('add_class_to_terms');
        Schema::dropIfExists('terms');
    }
};
