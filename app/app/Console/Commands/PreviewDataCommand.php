<?php

namespace App\Console\Commands;

use App\Models\Country;
use App\Models\EligibilityField;
use App\Models\EligibilityForm;
use App\Models\Post;
use App\Models\Program;
use Illuminate\Console\Command;

class PreviewDataCommand extends Command
{
    protected $signature = 'preview:data';

    protected $description = 'Dump the seed data the static preview needs (countries, programs, eligibility schemas) as JSON.';

    public function handle(): int
    {
        $payload = [
            'countries' => Country::query()->select(['id', 'name', 'slug'])->orderBy('sort_order')->get(),
            'programs' => Program::query()->select(['id', 'country_id', 'name', 'slug', 'code'])->orderBy('sort_order')->get(),
            'forms' => EligibilityForm::query()->select(['id', 'program_id'])->get(),
            'fields' => EligibilityField::query()
                ->select(['form_id', 'key', 'label', 'type', 'options', 'rules', 'weight', 'sort_order'])
                ->orderBy('sort_order')
                ->get(),
            'posts' => Post::query()
                ->select(['id', 'title', 'slug'])
                ->orderByDesc('published_at')
                ->get(),
        ];

        $this->output->write(json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }
}
