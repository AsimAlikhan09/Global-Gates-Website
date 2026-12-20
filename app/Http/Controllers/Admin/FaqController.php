<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\FaqDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFaqRequest;
use App\Http\Requests\Admin\UpdateFaqRequest;
use App\Models\Faq;
use App\Services\FaqService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function __construct(private FaqService $faqs) {}

    public function index(FaqDataTable $table): View
    {
        return view('admin.faqs.index', ['headers' => $table->headers()]);
    }

    public function datatable(Request $request, FaqDataTable $table): JsonResponse
    {
        return $table->json($request);
    }

    public function create(): View
    {
        return view('admin.faqs.create', $this->faqs->formOptions());
    }

    public function store(StoreFaqRequest $request): RedirectResponse
    {
        $this->faqs->create($request);

        return redirect()->route('admin.faqs.index')->with('status', 'FAQ saved.');
    }

    public function edit(Faq $faq): View
    {
        return view('admin.faqs.edit', ['faq' => $faq] + $this->faqs->formOptions());
    }

    public function update(UpdateFaqRequest $request, Faq $faq): RedirectResponse
    {
        $this->faqs->update($request, $faq);

        return redirect()->route('admin.faqs.index')->with('status', 'FAQ saved.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $this->faqs->delete($faq);

        return redirect()->route('admin.faqs.index')->with('status', 'FAQ deleted.');
    }
}
