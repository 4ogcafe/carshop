【バクリモーター】ウェブサイトから新しいお問い合わせが届きました

お名前: {{ $contact['name'] }}
メールアドレス: {{ $contact['email'] }}
電話番号: {{ $contact['phone'] ?: '未記入' }}
ご用件: {{ $subject }}

■ メッセージ
{{ $contact['message'] }}

--
バクリモーター（Bakuri Motor）
{{ $shop['url'] }}
