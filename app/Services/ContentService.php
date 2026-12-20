<?php

namespace App\Services;

use App\Enums\LeadSource;
use App\Http\Requests\StoreContactRequest;
use App\Models\Faq;
use App\Models\Lead;
use App\Models\Post;
use App\Models\Story;
use App\Models\TeamMember;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

class ContentService
{
    public function __construct(private LeadService $leads) {}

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
     * Paginated published blog posts, newest first, optionally of one category.
     */
    public function posts(int $perPage, ?string $category = null): LengthAwarePaginator
    {
        return Post::query()
            ->published()
            ->when($category, function ($q, $category) {
                $q->where('posts.category', $category);
            })
            ->orderByDesc('published_at')
            ->select(['id', 'title', 'slug', 'category', 'excerpt', 'cover', 'published_at', 'meta'])
            ->paginate($perPage)
            ->appends('category', $category);
    }

    /**
     * Categories that have at least one published article.
     */
    public function postCategories(): SupportCollection
    {
        return Post::query()->published()->whereNotNull('posts.category')->distinct()->orderBy('posts.category')->pluck('posts.category');
    }

    /**
     * The next few articles to read after the given one.
     */
    public function morePosts(Post $post, int $limit = 3): Collection
    {
        return Post::query()
            ->published()
            ->whereKeyNot($post->id)
            // Same category first, then the newest.
            ->orderByRaw('CASE WHEN posts.category = ? THEN 0 ELSE 1 END', [$post->category])
            ->orderByDesc('published_at')
            ->limit($limit)
            ->get(['id', 'title', 'slug', 'category', 'excerpt', 'cover', 'published_at', 'meta']);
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
        return $this->leads->capture(
            $request->safe()->only(['name', 'phone', 'email', 'service_id', 'package_id', 'utm_source', 'utm_medium', 'utm_campaign'])
                + ['answers' => ['message' => $request->validated('message')]],
            LeadSource::Contact,
        );
    }
}
