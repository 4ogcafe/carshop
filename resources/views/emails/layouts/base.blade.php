<!DOCTYPE html>
<html lang="{{ $lang ?? 'ja' }}">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Bakuri Motor' }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;font-family:-apple-system,BlinkMacSystemFont,'Hiragino Sans','Hiragino Kaku Gothic ProN','Yu Gothic',Meiryo,sans-serif;color:#0f172a;-webkit-font-smoothing:antialiased;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f1f5f9;padding:24px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background-color:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e2e8f0;">
          <!-- Header -->
          <tr>
            <td style="background-color:#0b1f4d;padding:24px 28px;text-align:left;">
              <div style="font-size:11px;font-weight:700;letter-spacing:0.18em;color:#93c5fd;text-transform:uppercase;">BAKURI MOTOR</div>
              <div style="font-size:20px;font-weight:800;color:#ffffff;margin-top:4px;line-height:1.3;">バクリモーター</div>
            </td>
          </tr>

          <!-- Content -->
          <tr>
            <td style="padding:28px;">
              @yield('content')
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background-color:#f8fafc;border-top:1px solid #e2e8f0;padding:20px 28px;font-size:12px;line-height:1.7;color:#475569;">
              <div style="font-weight:700;color:#0f172a;margin-bottom:4px;">
                {{ ($lang ?? 'ja') === 'en' ? 'Bakuri Motor' : 'バクリモーター（Bakuri Motor）' }}
              </div>
              @if(!empty($shop['address']))
                <div>{{ $shop['address'] }}</div>
              @endif
              @if(!empty($shop['phone']))
                <div>TEL: <a href="tel:{{ $shop['phone'] }}" style="color:#1d4ed8;text-decoration:none;">{{ $shop['phone'] }}</a></div>
              @endif
              <div style="white-space:pre-line;">{{ !empty($shop['hours']) ? $shop['hours'] : (($lang ?? 'ja') === 'en' ? 'Hours: Mon–Sat 9:00–18:00 (Closed Sun & Holidays)' : '営業時間: 月〜土 9:00〜18:00（日・祝定休）') }}</div>
              <div style="margin-top:6px;">
                <a href="{{ $shop['url'] }}" style="color:#1d4ed8;text-decoration:none;font-weight:600;">{{ $shop['url'] }}</a>
              </div>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
