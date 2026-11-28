<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->timestamp('slot_at');
            $table->string('mode', 20)->default('online');
            $table->string('status', 20)->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['slot_at', 'mode']);
            $table->index('slot_at');
            $table->index('status');
        });

        Schema::create('case_stages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('client_message')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['program_id', 'sort_order']);
        });

        Schema::create('cases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('program_id')->nullable()->constrained()->nullOnDelete();
            $table->string('case_code', 32)->unique();
            $table->foreignId('stage_id')->nullable()->constrained('case_stages')->nullOnDelete();
            $table->string('status', 20)->default('open');
            $table->timestamps();
            $table->softDeletes();

            $table->index('stage_id');
            $table->index('status');
        });

        Schema::create('case_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained()->cascadeOnDelete();
            $table->foreignId('stage_id')->nullable()->constrained('case_stages')->nullOnDelete();
            $table->text('message');
            $table->timestamps();

            $table->index(['case_id', 'created_at']);
        });

        Schema::create('case_otps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained()->cascadeOnDelete();
            $table->string('code');
            $table->timestamp('expires_at');
            $table->timestamp('consumed_at')->nullable();
            $table->timestamps();

            $table->index(['case_id', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('case_otps');
        Schema::dropIfExists('case_updates');
        Schema::dropIfExists('cases');
        Schema::dropIfExists('case_stages');
        Schema::dropIfExists('consultations');
    }
};
