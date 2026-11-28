<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\Post;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->pages() as $page) {
            Page::updateOrCreate(['slug' => $page['slug']], $page);
        }

        foreach ($this->posts() as $post) {
            Post::updateOrCreate(['slug' => $post['slug']], $post);
        }
    }

    private function pages(): array
    {
        return require __DIR__.'/pages.php';
    }

    private function posts(): array
    {
        return [
            [
                'slug' => 'how-to-choose-a-used-car',
                'title_ja' => '中古車を選ぶときに先に決めること',
                'title_en' => 'What to decide before you choose a used car',
                'excerpt_ja' => '予算、使い方、走行距離。この3つが決まると候補はかなり絞れます。',
                'excerpt_en' => 'Budget, how you will use it, and mileage. Those three narrow the list.',
                'published' => true,
                'published_at' => now()->subDays(6),
                'body_ja' => <<<'HTML'
<p>中古車はグレードと装備の組み合わせが多く、最初から車名だけで探すと時間がかかります。先に3つだけ決めてください。</p>
<h2>予算は総額で</h2>
<p>車両本体価格のほかに、税金、登録、納車費用がかかります。月々の支払いから逆算する場合も、頭金と総額の両方を先に置いておくと判断が早くなります。</p>
<h2>使い方</h2>
<p>通勤だけなら軽やコンパクトで足ります。家族の送迎や荷物が多いなら、スライドドアの有無で候補が変わります。</p>
<h2>走行距離は目安</h2>
<p>距離が少ないことだけが良い車ではありません。点検記録があり、消耗品が交換されている車の方が、距離の数字より安心なことがあります。</p>
<p>条件が決まったら在庫一覧から絞り込むか、お問い合わせでご希望をお知らせください。</p>
HTML,
                'body_en' => <<<'HTML'
<p>Used cars come in many grades. Searching by name alone takes longer than it needs to. Decide three things first.</p>
<h2>Budget the whole amount</h2>
<p>Tax, registration, and delivery sit on top of the car price. If you think in monthly payments, write down both the deposit and the total before you look.</p>
<h2>How you will use it</h2>
<p>A commute can be a kei or a compact. School runs and luggage usually need a sliding door.</p>
<h2>Mileage is a clue</h2>
<p>A low number is not the whole story. A car with service records and fresh wear parts can be the safer buy.</p>
<p>When those three are set, filter the inventory or send us what you need.</p>
HTML,
            ],
            [
                'slug' => 'what-we-check',
                'title_ja' => '展示前に見ているところ',
                'title_en' => 'What we check before a car is listed',
                'excerpt_ja' => '外装、機関、記録。掲載前に確認している項目です。',
                'excerpt_en' => 'Body, mechanicals, and paperwork we review before a car goes on the site.',
                'published' => true,
                'published_at' => now()->subDays(2),
                'body_ja' => <<<'HTML'
<p>掲載している車は、店頭に出す前に同じ順番で見ています。</p>
<h2>外装と内装</h2>
<p>傷、色の違い、室内の臭い、シートのへたりを確認し、写真で分かるものと現車で見てほしいものを分けてご説明します。</p>
<h2>機関</h2>
<p>エンジンの始動、変速、警告灯、下回りのオイルにじみを見ます。修復歴がある場合は、その位置を隠さずお伝えします。</p>
<h2>記録</h2>
<p>車検証の内容、整備記録、保証の残りがあればその期限を、見積りのときに一緒にお渡しします。</p>
HTML,
                'body_en' => <<<'HTML'
<p>Every car on the site is reviewed in the same order before it is offered.</p>
<h2>Body and cabin</h2>
<p>We look at marks, paint differences, smells, and seat wear, and we say what the photos show and what you should see in person.</p>
<h2>Mechanicals</h2>
<p>We check the start, the gear changes, warning lights, and oil leaks underneath. If there is accident repair, we tell you where it is.</p>
<h2>Papers</h2>
<p>The registration, service notes, and any remaining warranty period come with the quote.</p>
HTML,
            ],
            [
                'slug' => 'visit-the-shop',
                'title_ja' => 'ご来店の前に',
                'title_en' => 'Before you visit',
                'excerpt_ja' => '気になる車がある日は、先にご連絡いただくと試乗までスムーズです。',
                'excerpt_en' => 'A short message before you come makes the test drive easier.',
                'published' => true,
                'published_at' => now()->subDay(),
                'body_ja' => <<<'HTML'
<p>飛び込みでもご案内できます。見たい車が決まっている場合は、お問い合わせで車両名とご来店希望の時間を送ってください。</p>
<h2>営業時間</h2>
<p>月〜土 9:00〜18:00です。日曜・祝日は定休です。</p>
<h2>場所</h2>
<p>〒322-0602 栃木県栃木市西方町金井1708-1。お問い合わせページの地図から経路を確認できます。</p>
<p>試乗には運転免許証が必要です。雨の日も店内で仕様とお見積りをご説明できます。</p>
HTML,
                'body_en' => <<<'HTML'
<p>You can walk in. If you already know the car, send the name and the time you want to come through the contact form.</p>
<h2>Hours</h2>
<p>Monday to Saturday, 9:00–18:00. Closed Sundays and public holidays.</p>
<h2>Where</h2>
<p>1708-1 Kanai, Nishikata-machi, Tochigi-shi. The map on the contact page will give you a route.</p>
<p>Bring a driving licence for a test drive. On a wet day we can still go through the spec and the quote inside.</p>
HTML,
            ],
        ];
    }
}
