@extends('emails.layouts.base')

@section('content')
  @if($lang !== 'en')
    <p style="margin:0 0 14px;font-size:15px;font-weight:700;color:#0f172a;">
      {{ $inquiry->full_name }} 様
    </p>
    <p style="margin:0 0 18px;font-size:14px;line-height:1.8;color:#334155;">
      この度はバクリモーターへお問い合わせいただき、誠にありがとうございます。<br>
      以下の内容でお問い合わせを受け付けました。担当者より営業時間内にご連絡いたします。
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;border:1px solid #e2e8f0;margin-bottom:22px;font-size:14px;">
      <tr>
        <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;color:#475569;font-weight:700;width:36%;">お問い合わせ車両</td>
        <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#0f172a;font-weight:700;">{{ $carName }}（{{ $car->year }}年式）</td>
      </tr>
      <tr>
        <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;color:#475569;font-weight:700;">本体価格</td>
        <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#1d4ed8;font-weight:700;">¥{{ number_format((int) $car->price) }}（税込）</td>
      </tr>
      <tr>
        <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;color:#475569;font-weight:700;">ご希望連絡方法</td>
        <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#0f172a;">{{ $contactMethodLabel }}</td>
      </tr>
      @if($inquiry->preferred_viewing_date)
        <tr>
          <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;color:#475569;font-weight:700;">ご希望来店日</td>
          <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#0f172a;">{{ $inquiry->preferred_viewing_date }}</td>
        </tr>
      @endif
      @if($inquiry->message)
        <tr>
          <td style="padding:10px 14px;background-color:#f8fafc;color:#475569;font-weight:700;vertical-align:top;">メッセージ</td>
          <td style="padding:10px 14px;color:#0f172a;white-space:pre-line;">{{ $inquiry->message }}</td>
        </tr>
      @endif
    </table>

    <div style="margin-bottom:20px;">
      <a href="{{ $carUrl }}" style="display:inline-block;background-color:#1d4ed8;color:#ffffff;font-size:13px;font-weight:700;text-decoration:none;padding:11px 20px;border-radius:8px;">
        お問い合わせ車両ページを見る
      </a>
    </div>

    <p style="margin:0;font-size:12px;line-height:1.7;color:#64748b;">
      ※ お急ぎの場合はお電話でもお気軽にお問い合わせください。<br>
      ※ このメールにお心当たりがない場合は、お手数ですが本メールへの返信にてお知らせください。
    </p>
  @else
    <p style="margin:0 0 14px;font-size:15px;font-weight:700;color:#0f172a;">
      Hello {{ $inquiry->full_name }},
    </p>
    <p style="margin:0 0 18px;font-size:14px;line-height:1.8;color:#334155;">
      Thank you for contacting Bakuri Motor.<br>
      We have received your vehicle inquiry below and our staff will reply during business hours.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;border:1px solid #e2e8f0;margin-bottom:22px;font-size:14px;">
      <tr>
        <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;color:#475569;font-weight:700;width:36%;">Vehicle</td>
        <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#0f172a;font-weight:700;">{{ $car->year }} {{ $carName }}</td>
      </tr>
      <tr>
        <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;color:#475569;font-weight:700;">Price</td>
        <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#1d4ed8;font-weight:700;">¥{{ number_format((int) $car->price) }} (incl. tax)</td>
      </tr>
      <tr>
        <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;color:#475569;font-weight:700;">Preferred Contact</td>
        <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#0f172a;">{{ $contactMethodLabel }}</td>
      </tr>
      @if($inquiry->preferred_viewing_date)
        <tr>
          <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;color:#475569;font-weight:700;">Preferred Visit</td>
          <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#0f172a;">{{ $inquiry->preferred_viewing_date }}</td>
        </tr>
      @endif
      @if($inquiry->message)
        <tr>
          <td style="padding:10px 14px;background-color:#f8fafc;color:#475569;font-weight:700;vertical-align:top;">Message</td>
          <td style="padding:10px 14px;color:#0f172a;white-space:pre-line;">{{ $inquiry->message }}</td>
        </tr>
      @endif
    </table>

    <div style="margin-bottom:20px;">
      <a href="{{ $carUrl }}" style="display:inline-block;background-color:#1d4ed8;color:#ffffff;font-size:13px;font-weight:700;text-decoration:none;padding:11px 20px;border-radius:8px;">
        View Vehicle Page
      </a>
    </div>

    <p style="margin:0;font-size:12px;line-height:1.7;color:#64748b;">
      If you did not submit this inquiry, please reply to this email to let us know.
    </p>
  @endif
@endsection
