@extends('emails.layouts.base')

@section('content')
  @if($lang !== 'en')
    <p style="margin:0 0 14px;font-size:15px;font-weight:700;color:#0f172a;">
      {{ $contact['name'] }} 様
    </p>
    <p style="margin:0 0 18px;font-size:14px;line-height:1.8;color:#334155;">
      この度はバクリモーターへお問い合わせいただき、誠にありがとうございます。<br>
      以下の内容でお問い合わせを受け付けました。営業時間内に担当者より折り返しご連絡いたします。
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;border:1px solid #e2e8f0;margin-bottom:22px;font-size:14px;">
      <tr>
        <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;color:#475569;font-weight:700;width:34%;">ご用件</td>
        <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#0f172a;font-weight:600;">{{ $contact['subject'] }}</td>
      </tr>
      <tr>
        <td style="padding:10px 14px;background-color:#f8fafc;color:#475569;font-weight:700;vertical-align:top;">メッセージ</td>
        <td style="padding:10px 14px;color:#0f172a;white-space:pre-line;">{{ $contact['message'] }}</td>
      </tr>
    </table>

    <div style="margin-bottom:20px;">
      <a href="{{ $homeUrl }}" style="display:inline-block;background-color:#1d4ed8;color:#ffffff;font-size:13px;font-weight:700;text-decoration:none;padding:11px 20px;border-radius:8px;">
        バクリモーターを見る
      </a>
    </div>

    <p style="margin:0;font-size:12px;line-height:1.7;color:#64748b;">
      ※ このメールにお心当たりがない場合は、お手数ですが本メールへの返信にてお知らせください。
    </p>
  @else
    <p style="margin:0 0 14px;font-size:15px;font-weight:700;color:#0f172a;">
      Hello {{ $contact['name'] }},
    </p>
    <p style="margin:0 0 18px;font-size:14px;line-height:1.8;color:#334155;">
      Thank you for contacting Bakuri Motor.<br>
      We have received your message below and will reply during business hours.
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;border:1px solid #e2e8f0;margin-bottom:22px;font-size:14px;">
      <tr>
        <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;color:#475569;font-weight:700;width:34%;">Topic</td>
        <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#0f172a;font-weight:600;">{{ $contact['subject'] }}</td>
      </tr>
      <tr>
        <td style="padding:10px 14px;background-color:#f8fafc;color:#475569;font-weight:700;vertical-align:top;">Message</td>
        <td style="padding:10px 14px;color:#0f172a;white-space:pre-line;">{{ $contact['message'] }}</td>
      </tr>
    </table>

    <div style="margin-bottom:20px;">
      <a href="{{ $homeUrl }}" style="display:inline-block;background-color:#1d4ed8;color:#ffffff;font-size:13px;font-weight:700;text-decoration:none;padding:11px 20px;border-radius:8px;">
        Visit Bakuri Motor
      </a>
    </div>

    <p style="margin:0;font-size:12px;line-height:1.7;color:#64748b;">
      If you did not submit this message, please reply to this email to let us know.
    </p>
  @endif
@endsection
