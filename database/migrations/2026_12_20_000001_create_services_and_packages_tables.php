<?php

use App\Models\Lead;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Expression;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_ur')->nullable();
            $table->string('slug')->unique();
            $table->string('icon', 30)->default('globe');
            $table->string('scene', 10)->default('pk');
            $table->string('summary', 500)->nullable();
            $table->string('summary_ur', 500)->nullable();
            $table->text('body')->nullable();
            $table->text('body_ur')->nullable();
            $table->json('highlights')->nullable();
            $table->json('highlights_ur')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 300)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('name_ur')->nullable();
            $table->string('summary', 500)->nullable();
            $table->string('summary_ur', 500)->nullable();
            $table->json('features')->nullable();
            $table->json('features_ur')->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->string('currency', 3)->default('PKR');
            $table->string('duration', 60)->nullable();
            $table->string('duration_ur', 60)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['service_id', 'is_active', 'sort_order']);
        });

        Schema::table('programs', function (Blueprint $table) {
            $table->foreignId('service_id')->nullable()->after('country_id')->constrained()->nullOnDelete();
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 300)->nullable();
        });

        Schema::table('countries', function (Blueprint $table) {
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 300)->nullable();
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->string('category', 60)->nullable()->after('slug')->index();
            $table->string('cover')->nullable()->after('excerpt');
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 300)->nullable();
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->foreignId('service_id')->nullable()->after('program_id')->constrained()->nullOnDelete();
            $table->foreignId('package_id')->nullable()->after('service_id')->constrained()->nullOnDelete();
            // Last ten digits, so 0300…, +92 300… and 92300… are recognised as one person.
            $table->string('phone_key', 10)->nullable()->after('phone')->index();
            $table->index('source');
        });

        Schema::table('lead_notes', function (Blueprint $table) {
            $table->timestamp('completed_at')->nullable()->after('follow_up_at');
        });

        // A cancelled slot can be booked again; BookingService guards against double booking.
        Schema::table('consultations', function (Blueprint $table) {
            $table->dropUnique(['slot_at', 'mode']);
            $table->index(['slot_at', 'mode']);
        });

        Lead::query()->withTrashed()->toBase()->update([
            'phone_key' => new Expression("SUBSTR(REPLACE(REPLACE(REPLACE(REPLACE(phone, ' ', ''), '-', ''), '(', ''), ')', ''), -10)"),
        ]);
    }

    public function down(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            $table->dropIndex(['slot_at', 'mode']);
            $table->unique(['slot_at', 'mode']);
        });

        Schema::table('lead_notes', fn (Blueprint $table) => $table->dropColumn('completed_at'));

        Schema::table('leads', function (Blueprint $table) {
            $table->dropIndex(['phone_key']);
            $table->dropIndex(['source']);
            $table->dropConstrainedForeignId('package_id');
            $table->dropConstrainedForeignId('service_id');
            $table->dropColumn('phone_key');
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->dropIndex(['category']);
            $table->dropColumn(['category', 'cover', 'meta_title', 'meta_description']);
        });

        Schema::table('countries', fn (Blueprint $table) => $table->dropColumn(['meta_title', 'meta_description']));

        Schema::table('programs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('service_id');
            $table->dropColumn(['meta_title', 'meta_description']);
        });

        Schema::dropIfExists('packages');
        Schema::dropIfExists('services');
    }
};
