【バクリモーター】新しい車両お問い合わせが届きました

■ 対象車両
車両: {{ $carName }}（{{ $car->year }}年式 / 在庫番号 #{{ $car->id }}）
本体価格: ¥{{ number_format((int) $car->price) }}（税込）
車両URL: {{ $carUrl }}

■ お客様情報
お名前: {{ $inquiry->full_name }}
電話番号: {{ $inquiry->phone }}
メールアドレス: {{ $inquiry->email }}
ご希望連絡方法: {{ $contactMethodLabel }}
ご希望来店日: {{ $inquiry->preferred_viewing_date ?: '未記入' }}

■ メッセージ
{{ $inquiry->message ?: '（記入なし）' }}

管理画面: {{ $adminUrl }}
--
バクリモーター（Bakuri Motor）
{{ $shop['url'] }}
