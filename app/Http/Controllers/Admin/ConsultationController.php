<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\ResponseHelper;
use App\DataTables\ConsultationDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateConsultationRequest;
use App\Models\Consultation;
use App\Services\BookingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function __construct(private BookingService $booking) {}

    public function index(ConsultationDataTable $table): View
    {
        return view('admin.consultations.index', ['headers' => $table->headers()] + $this->booking->filterOptions());
    }

    public function datatable(Request $request, ConsultationDataTable $table): JsonResponse
    {
        return $table->json($request);
    }

    public function edit(Consultation $consultation): View
    {
        return view('admin.consultations.edit', [
            'consultation' => $consultation->load('lead:id,name,phone,email'),
        ] + $this->booking->filterOptions());
    }

    public function update(UpdateConsultationRequest $request, Consultation $consultation): RedirectResponse
    {
        $this->booking->updateStatus($request, $consultation);

        return ResponseHelper::redirect('admin.consultations.index', 'Consultation updated.');
    }
}
