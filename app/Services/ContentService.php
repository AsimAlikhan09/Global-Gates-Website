<?php

namespace App\Services;

use App\Enums\LeadStatus;
use App\Http\Requests\StoreContactRequest;
use App\Models\Faq;
use App\Models\Lead;
use App\Models\Post;
use App\Models\Story;
use App\Models\TeamMember;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ContentService
{
    /**
     * The team members shown on the about page, in display order.
     */
    public function team(): Collection
    {
        return TeamMember::query()
            ->select(['id', 'name', 'role', 'photo', 'bio', 'sort_order'])
            ->ordered()
            ->get();
    }

    /**
     * Paginated published success stories with their program and country names.
     */
    public function stories(int $perPage): LengthAwarePaginator
    {
        return Story::query()
            ->leftJoin('programs', 'programs.id', '=', 'stories.program_id')
            ->leftJoin('countries', 'countries.id', '=', 'stories.country_id')
            ->published()
            ->ordered()
            ->select([
                'stories.id',
                'stories.name',
                'stories.summary',
                'stories.proof_media',
                'stories.consent_at',
                'programs.name as program_name',
                'countries.name as country_name',
                'countries.flag as country_flag',
            ])
            ->paginate($perPage);
    }

    /**
     * Paginated published blog posts, newest first.
     */
    public function posts(int $perPage): LengthAwarePaginator
    {
        return Post::query()
            ->published()
            ->orderByDesc('published_at')
            ->select(['id', 'title', 'slug', 'excerpt', 'published_at', 'meta'])
            ->paginate($perPage);
    }

    /**
     * The next few articles to read after the given one.
     */
    public function morePosts(Post $post, int $limit = 3): Collection
    {
        return Post::query()
            ->published()
            ->whereKeyNot($post->id)
            ->orderByDesc('published_at')
            ->limit($limit)
            ->get(['id', 'title', 'slug', 'excerpt', 'published_at', 'meta']);
    }

    /**
     * A single published blog post by slug.
     */
    public function post(string $slug): Post
    {
        return Post::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();
    }

    /**
     * FAQs, optionally limited to a single program.
     */
    public function faqs(?int $programId = null): Collection
    {
        return Faq::query()
            ->when($programId, function ($q, $programId) {
                $q->where('faqs.program_id', $programId);
            })
            ->ordered()
            ->select(['id', 'program_id', 'question', 'answer', 'sort_order'])
            ->get();
    }

    /**
     * A few general FAQs (not tied to one program) for the home page.
     */
    public function generalFaqs(int $limit = 4): Collection
    {
        return Faq::query()
            ->whereNull('faqs.program_id')
            ->ordered()
            ->select(['id', 'program_id', 'question', 'answer', 'sort_order'])
            ->limit($limit)
            ->get();
    }

    /**
     * Persist a general contact enquiry as a lead.
     */
    public function contact(StoreContactRequest $request): Lead
    {
        return Lead::query()->create([
            'name' => $request->validated('name'),
            'phone' => $request->validated('phone'),
            'email' => $request->validated('email'),
            'answers' => ['message' => $request->validated('message')],
            'status' => LeadStatus::New,
            'source' => 'contact',
        ]);
    }
}
