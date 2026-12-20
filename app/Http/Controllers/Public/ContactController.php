<?php

namespace App\Http\Controllers\Public;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Services\ContentService;
use App\Services\ServiceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function __construct(private ContentService $content, private ServiceService $services) {}

    public function create(): View
    {
        return view('public.contact', ['services' => $this->services->catalogue()]);
    }

    public function store(StoreContactRequest $request): RedirectResponse
    {
        $this->content->contact($request);

        return ResponseHelper::redirect('contact.create', __('site.contact_done'));
    }
}
