<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 32);
            $table->string('email')->nullable();
            $table->foreignId('program_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('form_version')->nullable();
            $table->unsignedInteger('score')->default(0);
            $table->string('band', 20)->default('not_yet');
            $table->json('answers')->nullable();
            $table->string('status', 20)->default('new');
            $table->string('source', 40)->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('utm_source')->nullable();
            $table->string('utm_medium')->nullable();
            $table->string('utm_campaign')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('program_id');
            $table->index('phone');
            $table->index('created_at');
            $table->index(['assigned_to', 'status']);
        });

        Schema::create('lead_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('note');
            $table->timestamp('follow_up_at')->nullable();
            $table->timestamps();

            $table->index('lead_id');
            $table->index('follow_up_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_notes');
        Schema::dropIfExists('leads');
    }
};
