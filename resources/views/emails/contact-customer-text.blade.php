@if($lang !== 'en')
{{ $contact['name'] }} 様

この度はバクリモーターへお問い合わせいただき、誠にありがとうございます。
以下の内容でお問い合わせを受け付けました。営業時間内に担当者より折り返しご連絡いたします。

ご用件: {{ $contact['subject'] }}
メッセージ:
{{ $contact['message'] }}

サイト: {{ $homeUrl }}

--
バクリモーター（Bakuri Motor）
@if(!empty($shop['address'])){{ $shop['address'] }}
@endif
@if(!empty($shop['phone']))TEL: {{ $shop['phone'] }}
@endif
営業時間: 月〜土 9:00〜18:00（日・祝定休）
{{ $shop['url'] }}
@else
Hello {{ $contact['name'] }},

Thank you for contacting Bakuri Motor.
We have received your message below and will reply during business hours.

Topic: {{ $contact['subject'] }}
Message:
{{ $contact['message'] }}

Website: {{ $homeUrl }}

--
Bakuri Motor
@if(!empty($shop['address'])){{ $shop['address'] }}
@endif
@if(!empty($shop['phone']))TEL: {{ $shop['phone'] }}
@endif
Hours: Mon–Sat 9:00–18:00 (Closed Sun & Holidays)
{{ $shop['url'] }}
@endif
