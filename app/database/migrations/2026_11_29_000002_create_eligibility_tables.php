<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eligibility_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('version')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['program_id', 'is_active']);
        });

        Schema::create('eligibility_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('form_id')->constrained('eligibility_forms')->cascadeOnDelete();
            $table->string('key', 60);
            $table->string('label');
            $table->string('type', 30)->default('text');
            $table->json('options')->nullable();
            $table->json('rules')->nullable();
            $table->unsignedInteger('weight')->default(0);
            $table->string('depends_on', 60)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['form_id', 'key']);
            $table->index(['form_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eligibility_fields');
        Schema::dropIfExists('eligibility_forms');
    }
};
