<?php

use App\Models\EligibilityField;
use Illuminate\Database\Migrations\Migration;

/**
 * The website used to show its own wording over these short labels. It now shows the label
 * the office writes, so the starting labels become the full questions.
 */
return new class extends Migration
{
    public function up(): void
    {
        EligibilityField::query()->where('key', 'age')->where('label', 'Your age group')->update(['label' => 'What is your age group?']);
        EligibilityField::query()->where('key', 'education')->where('label', 'Highest education')->update(['label' => 'What is your highest education?']);
        EligibilityField::query()->where('key', 'experience')->where('label', 'Relevant work experience')->update(['label' => 'How much relevant work experience do you have?']);
        EligibilityField::query()->where('key', 'english')->where('label', 'English test result')->update(['label' => 'What is your English test result?']);
        EligibilityField::query()->where('key', 'funds')->where('label', 'Settlement funds available')->update(['label' => 'Do you have settlement funds available?']);
        EligibilityField::query()->where('key', 'health')->where('label', 'Health and character')->update(['label' => 'Are your health and police records clear?']);
    }

    public function down(): void
    {
        EligibilityField::query()->where('key', 'age')->where('label', 'What is your age group?')->update(['label' => 'Your age group']);
        EligibilityField::query()->where('key', 'education')->where('label', 'What is your highest education?')->update(['label' => 'Highest education']);
        EligibilityField::query()->where('key', 'experience')->where('label', 'How much relevant work experience do you have?')->update(['label' => 'Relevant work experience']);
        EligibilityField::query()->where('key', 'english')->where('label', 'What is your English test result?')->update(['label' => 'English test result']);
        EligibilityField::query()->where('key', 'funds')->where('label', 'Do you have settlement funds available?')->update(['label' => 'Settlement funds available']);
        EligibilityField::query()->where('key', 'health')->where('label', 'Are your health and police records clear?')->update(['label' => 'Health and character']);
    }
};
