@if($lang !== 'en')
{{ $inquiry->full_name }} 様

この度はバクリモーターへお問い合わせいただき、誠にありがとうございます。
以下の内容でお問い合わせを受け付けました。担当者より営業時間内にご連絡いたします。

■ お問い合わせ内容
車両: {{ $carName }}（{{ $car->year }}年式）
本体価格: ¥{{ number_format((int) $car->price) }}（税込）
ご希望連絡方法: {{ $contactMethodLabel }}
@if($inquiry->preferred_viewing_date)ご希望来店日: {{ $inquiry->preferred_viewing_date }}
@endif
@if($inquiry->message)メッセージ:
{{ $inquiry->message }}
@endif

車両ページ: {{ $carUrl }}

--
バクリモーター（Bakuri Motor）
@if(!empty($shop['address'])){{ $shop['address'] }}
@endif
@if(!empty($shop['phone']))TEL: {{ $shop['phone'] }}
@endif
営業時間: 月〜土 9:00〜18:00（日・祝定休）
{{ $shop['url'] }}
@else
Hello {{ $inquiry->full_name }},

Thank you for contacting Bakuri Motor.
We have received your vehicle inquiry and will reply during business hours.

Vehicle: {{ $car->year }} {{ $carName }}
Price: ¥{{ number_format((int) $car->price) }} (incl. tax)
Preferred Contact: {{ $contactMethodLabel }}
@if($inquiry->preferred_viewing_date)Preferred Visit: {{ $inquiry->preferred_viewing_date }}
@endif
@if($inquiry->message)Message:
{{ $inquiry->message }}
@endif

Vehicle page: {{ $carUrl }}

--
Bakuri Motor
@if(!empty($shop['address'])){{ $shop['address'] }}
@endif
@if(!empty($shop['phone']))TEL: {{ $shop['phone'] }}
@endif
Hours: Mon–Sat 9:00–18:00 (Closed Sun & Holidays)
{{ $shop['url'] }}
@endif
