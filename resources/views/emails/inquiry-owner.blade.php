@extends('emails.layouts.base')

@section('content')
  <div style="display:inline-block;background-color:#eff6ff;color:#1d4ed8;font-size:11px;font-weight:700;padding:4px 10px;border-radius:999px;margin-bottom:14px;">
    新しい車両お問い合わせ
  </div>

  <h1 style="margin:0 0 12px;font-size:18px;font-weight:800;color:#0f172a;line-height:1.4;">
    ウェブサイトから車両のお問い合わせが届きました
  </h1>

  <p style="margin:0 0 20px;font-size:14px;line-height:1.7;color:#334155;">
    下記の内容でお客様よりお問い合わせを受信しました。このメールに直接返信すると、お客様へ返信できます。
  </p>

  <!-- Vehicle Summary -->
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;margin-bottom:20px;">
    <tr>
      <td style="padding:14px 16px;">
        <div style="font-size:11px;font-weight:700;color:#64748b;margin-bottom:4px;">対象車両（在庫番号 #{{ $car->id }}）</div>
        <div style="font-size:16px;font-weight:800;color:#0f172a;">{{ $carName }}（{{ $car->year }}年式）</div>
        <div style="font-size:14px;font-weight:700;color:#1d4ed8;margin-top:4px;">本体価格: ¥{{ number_format((int) $car->price) }}（税込）</div>
      </td>
    </tr>
  </table>

  <!-- Customer Details -->
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;border:1px solid #e2e8f0;margin-bottom:22px;font-size:14px;">
    <tr>
      <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;color:#475569;font-weight:700;width:34%;">お名前</td>
      <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#0f172a;font-weight:600;">{{ $inquiry->full_name }}</td>
    </tr>
    <tr>
      <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;color:#475569;font-weight:700;">電話番号</td>
      <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#0f172a;">
        <a href="tel:{{ $inquiry->phone }}" style="color:#1d4ed8;text-decoration:none;">{{ $inquiry->phone }}</a>
      </td>
    </tr>
    <tr>
      <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;color:#475569;font-weight:700;">メールアドレス</td>
      <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#0f172a;">
        <a href="mailto:{{ $inquiry->email }}" style="color:#1d4ed8;text-decoration:none;">{{ $inquiry->email }}</a>
      </td>
    </tr>
    <tr>
      <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;color:#475569;font-weight:700;">ご希望連絡方法</td>
      <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#0f172a;">{{ $contactMethodLabel }}</td>
    </tr>
    <tr>
      <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;color:#475569;font-weight:700;">ご希望来店日</td>
      <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#0f172a;">{{ $inquiry->preferred_viewing_date ?: '未記入' }}</td>
    </tr>
    <tr>
      <td style="padding:10px 14px;background-color:#f8fafc;color:#475569;font-weight:700;vertical-align:top;">メッセージ</td>
      <td style="padding:10px 14px;color:#0f172a;white-space:pre-line;">{{ $inquiry->message ?: '（記入なし）' }}</td>
    </tr>
  </table>

  <table role="presentation" cellpadding="0" cellspacing="0">
    <tr>
      <td style="padding-right:10px;">
        <a href="{{ $carUrl }}" style="display:inline-block;background-color:#1d4ed8;color:#ffffff;font-size:13px;font-weight:700;text-decoration:none;padding:11px 18px;border-radius:8px;">
          車両ページを見る
        </a>
      </td>
      <td>
        <a href="{{ $adminUrl }}" style="display:inline-block;background-color:#0f172a;color:#ffffff;font-size:13px;font-weight:700;text-decoration:none;padding:11px 18px;border-radius:8px;">
          管理画面で確認
        </a>
      </td>
    </tr>
  </table>
@endsection
