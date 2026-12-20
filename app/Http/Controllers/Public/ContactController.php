<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Services\ContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function __construct(private ContentService $content) {}

    public function create(): View
    {
        return view('public.contact');
    }

    public function store(StoreContactRequest $request): RedirectResponse
    {
        $this->content->contact($request);

        return redirect()->route('contact.create')->with('status', 'Thank you. Our team will contact you shortly.');
    }
}
