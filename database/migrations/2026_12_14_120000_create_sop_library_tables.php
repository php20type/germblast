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
        Schema::create('sop_sections', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('sop_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sop_section_id')->constrained('sop_sections')->restrictOnDelete();
            $table->string('sop_number')->nullable();
            $table->string('name');
            $table->string('revision')->nullable();
            $table->string('revision_date')->nullable();
            $table->string('file_path');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sop_documents');
        Schema::dropIfExists('sop_sections');
    }
};
