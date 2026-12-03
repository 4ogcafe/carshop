<?php

namespace App\Services;

use App\Models\CarListing;
use App\Models\Inquiry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SalesReportService
{
    /**
     * @return array{start: ?Carbon, end: ?Carbon, label: string}
     */
    public static function resolveDateRange(array $filters): array
    {
        $period = (string) ($filters['period'] ?? 'this_month');

        return match ($period) {
            'this_month' => [
                'start' => now()->startOfMonth(),
                'end'   => now()->endOfDay(),
                'label' => '今月（'.now()->format('Y年m月').'）',
            ],
            'last_month' => [
                'start' => now()->subMonthNoOverflow()->startOfMonth(),
                'end'   => now()->subMonthNoOverflow()->endOfMonth(),
                'label' => '先月（'.now()->subMonthNoOverflow()->format('Y年m月').'）',
            ],
            'last_90_days' => [
                'start' => now()->subDays(90)->startOfDay(),
                'end'   => now()->endOfDay(),
                'label' => '過去90日間',
            ],
            'this_year' => [
                'start' => now()->startOfYear(),
                'end'   => now()->endOfDay(),
                'label' => '今年（'.now()->format('Y年').'）',
            ],
            'custom' => [
                'start' => filled($filters['startDate'] ?? null) ? Carbon::parse($filters['startDate'])->startOfDay() : null,
                'end'   => filled($filters['endDate'] ?? null) ? Carbon::parse($filters['endDate'])->endOfDay() : null,
                'label' => trim(
                    (filled($filters['startDate'] ?? null) ? Carbon::parse($filters['startDate'])->format('Y/m/d') : '指定なし')
                    .' 〜 '
                    .(filled($filters['endDate'] ?? null) ? Carbon::parse($filters['endDate'])->format('Y/m/d') : '指定なし')
                ),
            ],
            default => [
                'start' => null,
                'end'   => null,
                'label' => '全期間',
            ],
        };
    }

    public static function soldQuery(array $filters): Builder
    {
        $range = self::resolveDateRange($filters);

        $query = CarListing::query()
            ->where('status', 'sold');

        if ($range['start']) {
            $query->where('sold_at', '>=', $range['start']);
        }
        if ($range['end']) {
            $query->where('sold_at', '<=', $range['end']);
        }
        if (filled($filters['make'] ?? null)) {
            $query->where('make', $filters['make']);
        }
        if (filled($filters['bodyType'] ?? null)) {
            $query->where('body_type', $filters['bodyType']);
        }

        return $query;
    }

    public static function reportQuery(array $filters): Builder
    {
        $status = (string) ($filters['status'] ?? 'all');
        $range = self::resolveDateRange($filters);

        $query = CarListing::query()->whereNull('archived_at');

        if (in_array($status, ['available', 'reserved', 'sold'], true)) {
            $query->where('status', $status);
        }

        if (filled($filters['make'] ?? null)) {
            $query->where('make', $filters['make']);
        }
        if (filled($filters['bodyType'] ?? null)) {
            $query->where('body_type', $filters['bodyType']);
        }

        $dateColumn = $status === 'sold' ? 'sold_at' : 'created_at';
        if ($range['start']) {
            $query->where($dateColumn, '>=', $range['start']);
        }
        if ($range['end']) {
            $query->where($dateColumn, '<=', $range['end']);
        }

        return $query->orderByDesc($dateColumn)->orderByDesc('id');
    }

    /**
     * @return array<string, mixed>
     */
    public static function summary(array $filters): array
    {
        $range = self::resolveDateRange($filters);

        $soldQuery = self::soldQuery($filters);
        $soldCount = (clone $soldQuery)->count();
        $salesRevenue = (int) (clone $soldQuery)->sum('price');
        $avgSalePrice = $soldCount > 0 ? (int) round($salesRevenue / $soldCount) : 0;

        $stockQuery = CarListing::query()
            ->whereNull('archived_at')
            ->where('status', 'available');

        if (filled($filters['make'] ?? null)) {
            $stockQuery->where('make', $filters['make']);
        }
        if (filled($filters['bodyType'] ?? null)) {
            $stockQuery->where('body_type', $filters['bodyType']);
        }

        $availableCount = (clone $stockQuery)->count();
        $availableValue = (int) (clone $stockQuery)->sum('price');

        $reservedCount = CarListing::query()
            ->whereNull('archived_at')
            ->where('status', 'reserved')
            ->when(filled($filters['make'] ?? null), fn (Builder $q) => $q->where('make', $filters['make']))
            ->when(filled($filters['bodyType'] ?? null), fn (Builder $q) => $q->where('body_type', $filters['bodyType']))
            ->count();

        $totalViews = (int) CarListing::query()
            ->when(filled($filters['make'] ?? null), fn (Builder $q) => $q->where('make', $filters['make']))
            ->when(filled($filters['bodyType'] ?? null), fn (Builder $q) => $q->where('body_type', $filters['bodyType']))
            ->sum('views');

        $totalPublished = CarListing::query()
            ->whereNull('archived_at')
            ->where('published', true)
            ->count();

        $inspectionSoon = (clone $stockQuery)
            ->whereNotNull('inspection_expiry')
            ->whereBetween('inspection_expiry', [now(), now()->addMonths(3)])
            ->count();

        $expiringSoldSoon = CarListing::query()
            ->where('status', 'sold')
            ->whereNotNull('sold_at')
            ->where('sold_at', '<=', now()->subDays(60))
            ->count();

        $inquiriesToday = Inquiry::whereDate('created_at', today())->count();
        $inquiriesWeek = Inquiry::where('created_at', '>=', now()->startOfWeek())->count();
        $unreadInquiries = Inquiry::where('read', false)->count();

        return [
            'periodLabel'      => $range['label'],
            'soldCount'        => $soldCount,
            'salesRevenue'     => $salesRevenue,
            'avgSalePrice'     => $avgSalePrice,
            'availableCount'   => $availableCount,
            'availableValue'   => $availableValue,
            'reservedCount'    => $reservedCount,
            'totalViews'       => $totalViews,
            'totalPublished'   => $totalPublished,
            'inspectionSoon'   => $inspectionSoon,
            'expiringSoldSoon' => $expiringSoldSoon,
            'inquiriesToday'   => $inquiriesToday,
            'inquiriesWeek'    => $inquiriesWeek,
            'unreadInquiries'  => $unreadInquiries,
        ];
    }

    /**
     * @return array{labels: list<string>, counts: list<int>, revenues: list<int>}
     */
    public static function monthlySalesTrend(array $filters, int $months = 6): array
    {
        $labels = [];
        $counts = [];
        $revenues = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $monthStart = now()->subMonthsNoOverflow($i)->startOfMonth();
            $monthEnd = $monthStart->copy()->endOfMonth();

            $q = CarListing::query()
                ->where('status', 'sold')
                ->whereBetween('sold_at', [$monthStart, $monthEnd])
                ->when(filled($filters['make'] ?? null), fn (Builder $query) => $query->where('make', $filters['make']))
                ->when(filled($filters['bodyType'] ?? null), fn (Builder $query) => $query->where('body_type', $filters['bodyType']));

            $labels[] = $monthStart->format('Y/m');
            $counts[] = (clone $q)->count();
            $revenues[] = (int) round(((int) (clone $q)->sum('price')) / 10000); // 万円
        }

        return [
            'labels'   => $labels,
            'counts'   => $counts,
            'revenues' => $revenues,
        ];
    }

    public static function exportCsv(array $filters): StreamedResponse
    {
        $filename = 'bakuri-sales-report-'.now()->format('Ymd-His').'.csv';
        $rows = self::reportQuery($filters)->get();

        return response()->streamDownload(function () use ($rows): void {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Microsoft Excel Japanese compatibility
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                '在庫番号',
                'ステータス',
                'メーカー',
                'モデル',
                '年式',
                'ボディタイプ',
                '走行距離(km)',
                '本体価格(税込・円)',
                '燃料',
                'ミッション',
                '成約日',
                '登録日',
            ]);

            $statusLabels = CarListing::statusOptions();
            $fuelLabels = CarListing::fuelTypeOptions();
            $transLabels = CarListing::transmissionOptions();
            $bodyLabels = CarListing::bodyTypeOptions();

            foreach ($rows as $car) {
                fputcsv($handle, [
                    $car->id,
                    $statusLabels[$car->status] ?? $car->status,
                    CarListing::makeLabel($car->make),
                    $car->model,
                    $car->year,
                    $bodyLabels[$car->body_type] ?? $car->body_type,
                    $car->mileage,
                    $car->price,
                    $fuelLabels[$car->fuel_type] ?? $car->fuel_type,
                    $transLabels[$car->transmission] ?? $car->transmission,
                    $car->sold_at?->format('Y-m-d') ?? '',
                    $car->created_at?->format('Y-m-d') ?? '',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
