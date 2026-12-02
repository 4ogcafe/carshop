@extends('emails.layouts.base')

@section('content')
  <div style="display:inline-block;background-color:#eff6ff;color:#1d4ed8;font-size:11px;font-weight:700;padding:4px 10px;border-radius:999px;margin-bottom:14px;">
    お問い合わせフォーム
  </div>

  <h1 style="margin:0 0 12px;font-size:18px;font-weight:800;color:#0f172a;line-height:1.4;">
    ウェブサイトから新しいお問い合わせが届きました
  </h1>

  <p style="margin:0 0 20px;font-size:14px;line-height:1.7;color:#334155;">
    下記の内容でお問い合わせを受信しました。このメールに直接返信すると、お客様へ返信できます。
  </p>

  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;border:1px solid #e2e8f0;margin-bottom:22px;font-size:14px;">
    <tr>
      <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;color:#475569;font-weight:700;width:34%;">お名前</td>
      <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#0f172a;font-weight:600;">{{ $contact['name'] }}</td>
    </tr>
    <tr>
      <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;color:#475569;font-weight:700;">メールアドレス</td>
      <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#0f172a;">
        <a href="mailto:{{ $contact['email'] }}" style="color:#1d4ed8;text-decoration:none;">{{ $contact['email'] }}</a>
      </td>
    </tr>
    <tr>
      <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;color:#475569;font-weight:700;">電話番号</td>
      <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#0f172a;">
        @if(!empty($contact['phone']))
          <a href="tel:{{ $contact['phone'] }}" style="color:#1d4ed8;text-decoration:none;">{{ $contact['phone'] }}</a>
        @else
          未記入
        @endif
      </td>
    </tr>
    <tr>
      <td style="padding:10px 14px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;color:#475569;font-weight:700;">ご用件</td>
      <td style="padding:10px 14px;border-bottom:1px solid #e2e8f0;color:#0f172a;font-weight:600;">{{ $subject }}</td>
    </tr>
    <tr>
      <td style="padding:10px 14px;background-color:#f8fafc;color:#475569;font-weight:700;vertical-align:top;">メッセージ</td>
      <td style="padding:10px 14px;color:#0f172a;white-space:pre-line;">{{ $contact['message'] }}</td>
    </tr>
  </table>
@endsection
