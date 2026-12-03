<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarListing;
use App\Services\SalesReportService;
use App\Support\ShopMail;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SalesReportController extends Controller
{
    public function exportCsv(Request $request): StreamedResponse
    {
        abort_unless($request->user()?->isManager(), 403);

        return SalesReportService::exportCsv($this->extractFilters($request));
    }

    public function print(Request $request): View
    {
        abort_unless($request->user()?->isManager(), 403);

        $filters = $this->extractFilters($request);
        $summary = SalesReportService::summary($filters);
        $cars = SalesReportService::reportQuery($filters)->get();

        return view('admin.sales-report-print', [
            'filters'      => $filters,
            'summary'      => $summary,
            'cars'         => $cars,
            'totalAmount'  => (int) $cars->sum('price'),
            'statusLabels' => CarListing::statusOptions(),
            'bodyLabels'   => CarListing::bodyTypeOptions(),
            'shop'         => ShopMail::shopInfo(),
            'exportUrl'    => route('admin.sales-report.export', array_filter($filters, fn ($v) => $v !== null && $v !== '')),
        ]);
    }

    /** @return array<string, mixed> */
    private function extractFilters(Request $request): array
    {
        return [
            'period'    => $request->string('period')->toString() ?: 'this_month',
            'startDate' => $request->string('startDate')->toString() ?: null,
            'endDate'   => $request->string('endDate')->toString() ?: null,
            'make'      => $request->string('make')->toString() ?: null,
            'bodyType'  => $request->string('bodyType')->toString() ?: null,
            'status'    => $request->string('status')->toString() ?: 'all',
        ];
    }
}
