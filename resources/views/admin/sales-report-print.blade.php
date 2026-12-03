<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>販売・在庫レポート | バクリモーター</title>
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      padding: 24px;
      font-family: -apple-system, BlinkMacSystemFont, "Hiragino Sans", "Hiragino Kaku Gothic ProN", "Yu Gothic", Meiryo, sans-serif;
      color: #0f172a;
      background: #f1f5f9;
    }
    .toolbar {
      max-width: 1000px;
      margin: 0 auto 16px;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
    }
    .toolbar .group { display: flex; gap: 8px; flex-wrap: wrap; }
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 10px 16px;
      border-radius: 8px;
      font-size: 13px;
      font-weight: 700;
      text-decoration: none;
      border: 1px solid #cbd5e1;
      background: #fff;
      color: #0f172a;
      cursor: pointer;
    }
    .btn-primary {
      background: #023080;
      border-color: #023080;
      color: #fff;
    }
    .sheet {
      max-width: 1000px;
      margin: 0 auto;
      background: #fff;
      border-radius: 12px;
      border: 1px solid #e2e8f0;
      padding: 32px;
      box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    }
    .header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      border-bottom: 2px solid #023080;
      padding-bottom: 16px;
      margin-bottom: 20px;
      gap: 16px;
    }
    .brand { font-size: 11px; font-weight: 800; letter-spacing: 0.16em; color: #023080; }
    h1 { margin: 4px 0 0; font-size: 22px; font-weight: 900; }
    .meta { text-align: right; font-size: 12px; color: #475569; line-height: 1.6; }
    .filters {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      padding: 10px 14px;
      font-size: 12px;
      color: #334155;
      margin-bottom: 20px;
      display: flex;
      flex-wrap: wrap;
      gap: 16px;
    }
    .kpis {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 12px;
      margin-bottom: 24px;
    }
    .kpi {
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      padding: 12px 14px;
      background: #fff;
    }
    .kpi-label { font-size: 11px; font-weight: 700; color: #64748b; }
    .kpi-value { font-size: 20px; font-weight: 900; color: #023080; margin-top: 4px; }
    .kpi-sub { font-size: 11px; color: #64748b; margin-top: 2px; }
    table { width: 100%; border-collapse: collapse; font-size: 12px; }
    th {
      background: #023080;
      color: #fff;
      text-align: left;
      padding: 9px 10px;
      font-weight: 700;
      white-space: nowrap;
    }
    td {
      padding: 8px 10px;
      border-bottom: 1px solid #e2e8f0;
      vertical-align: middle;
    }
    tr:nth-child(even) td { background: #f8fafc; }
    .num { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
    .badge {
      display: inline-block;
      padding: 2px 8px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 700;
    }
    .badge-sold { background: #fee2e2; color: #b91c1c; }
    .badge-available { background: #dcfce7; color: #15803d; }
    .badge-reserved { background: #fef3c7; color: #b45309; }
    tfoot td {
      background: #eff6ff !important;
      font-weight: 900;
      border-top: 2px solid #023080;
      font-size: 13px;
    }
    @media (max-width: 720px) {
      .kpis { grid-template-columns: repeat(2, 1fr); }
      .header { flex-direction: column; }
      .meta { text-align: left; }
    }
    @media print {
      body { background: #fff; padding: 0; }
      .toolbar { display: none !important; }
      .sheet { box-shadow: none; border: none; padding: 0; max-width: 100%; }
      @page { size: A4 landscape; margin: 12mm; }
    }
  </style>
</head>
<body>
  <div class="toolbar">
    <a href="/admin" class="btn">← ダッシュボードへ戻る</a>
    <div class="group">
      <a href="{{ $exportUrl }}" class="btn">CSVエクスポート</a>
      <button type="button" onclick="window.print()" class="btn btn-primary">印刷 / PDF保存</button>
    </div>
  </div>

  <div class="sheet">
    <div class="header">
      <div>
        <div class="brand">BAKURI MOTOR · バクリモーター</div>
        <h1>販売・在庫レポート</h1>
      </div>
      <div class="meta">
        <div>出力日時: {{ now()->format('Y年m月d日 H:i') }}</div>
        @if(!empty($shop['address']))<div>{{ $shop['address'] }}</div>@endif
        @if(!empty($shop['phone']))<div>TEL: {{ $shop['phone'] }}</div>@endif
      </div>
    </div>

    <div class="filters">
      <div><strong>期間:</strong> {{ $summary['periodLabel'] }}</div>
      <div><strong>ステータス:</strong> {{ $filters['status'] === 'all' ? 'すべて' : ($statusLabels[$filters['status']] ?? $filters['status']) }}</div>
      <div><strong>メーカー:</strong> {{ $filters['make'] ? \App\Models\CarListing::makeLabel($filters['make']) : 'すべて' }}</div>
      <div><strong>ボディタイプ:</strong> {{ $filters['bodyType'] ? ($bodyLabels[$filters['bodyType']] ?? $filters['bodyType']) : 'すべて' }}</div>
    </div>

    <div class="kpis">
      <div class="kpi">
        <div class="kpi-label">売上合計（期間内成約）</div>
        <div class="kpi-value">¥{{ number_format($summary['salesRevenue']) }}</div>
        <div class="kpi-sub">成約 {{ $summary['soldCount'] }}台</div>
      </div>
      <div class="kpi">
        <div class="kpi-label">平均成約価格</div>
        <div class="kpi-value">¥{{ number_format($summary['avgSalePrice']) }}</div>
        <div class="kpi-sub">税込本体価格ベース</div>
      </div>
      <div class="kpi">
        <div class="kpi-label">販売中の在庫</div>
        <div class="kpi-value">{{ $summary['availableCount'] }} 台</div>
        <div class="kpi-sub">商談中 {{ $summary['reservedCount'] }}台</div>
      </div>
      <div class="kpi">
        <div class="kpi-label">現在の在庫総額</div>
        <div class="kpi-value">¥{{ number_format($summary['availableValue']) }}</div>
        <div class="kpi-sub">販売中車両の合計</div>
      </div>
    </div>

    <table>
      <thead>
        <tr>
          <th>No.</th>
          <th>ステータス</th>
          <th>メーカー / モデル</th>
          <th class="num">年式</th>
          <th>ボディ</th>
          <th class="num">走行距離</th>
          <th class="num">本体価格（税込）</th>
          <th>成約日</th>
          <th>登録日</th>
        </tr>
      </thead>
      <tbody>
        @forelse($cars as $car)
          <tr>
            <td>#{{ $car->id }}</td>
            <td>
              <span class="badge badge-{{ $car->status }}">
                {{ $statusLabels[$car->status] ?? $car->status }}
              </span>
            </td>
            <td><strong>{{ \App\Models\CarListing::makeLabel($car->make) }}</strong> {{ $car->model }}</td>
            <td class="num">{{ $car->year }}年</td>
            <td>{{ $bodyLabels[$car->body_type] ?? $car->body_type }}</td>
            <td class="num">{{ number_format((int) $car->mileage) }} km</td>
            <td class="num"><strong>¥{{ number_format((int) $car->price) }}</strong></td>
            <td>{{ $car->sold_at?->format('Y/m/d') ?? '—' }}</td>
            <td>{{ $car->created_at?->format('Y/m/d') ?? '—' }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="9" style="text-align:center;padding:28px;color:#64748b;">
              該当する車両データはありません。
            </td>
          </tr>
        @endforelse
      </tbody>
      @if($cars->isNotEmpty())
        <tfoot>
          <tr>
            <td colspan="6">合計（{{ $cars->count() }}台）</td>
            <td class="num">¥{{ number_format($totalAmount) }}</td>
            <td colspan="2"></td>
          </tr>
        </tfoot>
      @endif
    </table>
  </div>
</body>
</html>
