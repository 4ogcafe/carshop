<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class CarListing extends Model
{
    protected $fillable = [
        'make', 'model', 'year', 'mileage', 'price',
        'fuel_type', 'transmission', 'body_color', 'body_type',
        'inspection_expiry', 'condition_grade',
        'description_ja', 'description_en',
        'video_url', 'vehicle_history_pdf', 'photos',
        'status', 'views', 'published', 'is_featured', 'is_popular',
        'sold_at', 'archived_at', 'created_by',
    ];

    protected $casts = [
        'photos' => 'array',
        'inspection_expiry' => 'date',
        'sold_at' => 'datetime',
        'archived_at' => 'datetime',
        'published' => 'boolean',
        'is_featured' => 'boolean',
        'is_popular' => 'boolean',
        'price' => 'integer',
        'mileage' => 'integer',
        'year' => 'integer',
    ];

    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePublic(Builder $query): Builder
    {
        return $query->where('published', true)->whereNull('archived_at');
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', 'available');
    }

    public function getDescriptionAttribute(): string
    {
        $locale = app()->getLocale();
        return $locale === 'en' && $this->description_en
            ? $this->description_en
            : $this->description_ja;
    }

    public static function makeOptions(): array
    {
        return [
            'Toyota' => 'トヨタ',
            'Honda' => 'ホンダ',
            'Nissan' => '日産',
            'Mazda' => 'マツダ',
            'Subaru' => 'スバル',
            'Suzuki' => 'スズキ',
            'Daihatsu' => 'ダイハツ',
            'Mitsubishi' => '三菱',
            'Lexus' => 'レクサス',
            'Isuzu' => 'いすゞ',
            'Hino' => '日野',
            'Other' => 'その他',
        ];
    }

    public static function makeLabel(?string $make): string
    {
        if ($make === null || $make === '') {
            return '';
        }

        return self::makeOptions()[$make] ?? $make;
    }

    public static function makes(): array
    {
        return array_keys(self::makeOptions());
    }

    public static function bodyTypes(): array
    {
        return [
            'Sedan', 'SUV', 'Kei', 'Minivan', 'Hatchback',
            'Coupe', 'Truck/Van', 'Convertible', 'Other',
        ];
    }

    public static function bodyTypeOptions(): array
    {
        return [
            'Sedan' => 'セダン',
            'SUV' => 'SUV',
            'Kei' => '軽自動車',
            'Minivan' => 'ミニバン',
            'Hatchback' => 'ハッチバック',
            'Coupe' => 'クーペ',
            'Truck/Van' => 'トラック / バン',
            'Convertible' => 'オープン',
            'Other' => 'その他',
        ];
    }

    public static function fuelTypeOptions(): array
    {
        return [
            'gasoline' => 'ガソリン',
            'hybrid' => 'ハイブリッド',
            'ev' => '電気自動車',
            'diesel' => 'ディーゼル',
            'other' => 'その他',
        ];
    }

    public static function transmissionOptions(): array
    {
        return [
            'at' => 'AT（オートマ）',
            'mt' => 'MT（マニュアル）',
        ];
    }

    public static function statusOptions(): array
    {
        return [
            'available' => '在庫あり',
            'reserved' => '商談中',
            'sold' => '売約済',
        ];
    }

    public static function conditionGradeOptions(): array
    {
        return [
            'S' => 'S（極上）',
            '6' => '6',
            '5' => '5',
            '4.5' => '4.5',
            '4' => '4',
            '3.5' => '3.5',
            '3' => '3',
            '2' => '2',
            '1' => '1',
            'R' => 'R（修復歴あり）',
        ];
    }

    public static function modelSuggestions(?string $make): array
    {
        return match ($make) {
            'Toyota' => ['プリウス', 'アクア', 'ヤリス', 'カローラ', 'RAV4', 'ハリアー', 'アルファード', 'ヴォクシー', 'シエンタ', 'ランドクルーザー'],
            'Honda' => ['フィット', 'ヴェゼル', 'フリード', 'N-BOX', 'ステップワゴン', 'シビック', 'オデッセイ', 'ZR-V'],
            'Nissan' => ['ノート', 'セレナ', 'エクストレイル', 'キックス', 'デイズ', 'リーフ', 'スカイライン'],
            'Mazda' => ['CX-5', 'CX-30', 'CX-60', 'MAZDA3', 'ロードスター', 'CX-8'],
            'Subaru' => ['フォレスター', 'インプレッサ', 'レヴォーグ', 'XV', 'レガシィ'],
            'Suzuki' => ['スペーシア', 'ハスラー', 'スイフト', 'ジムニー', 'ソリオ', 'エブリイ'],
            'Daihatsu' => ['タント', 'ムーヴ', 'ミライース', 'ロッキー', 'タフト'],
            'Mitsubishi' => ['アウトランダー', 'デリカ', 'ekワゴン', 'エクリプスクロス'],
            'Lexus' => ['NX', 'RX', 'UX', 'IS', 'LS', 'LBX'],
            default => [],
        };
    }

    public static function draftDescription(array $data): string
    {
        $make = self::makeLabel($data['make'] ?? '');
        $model = $data['model'] ?? '';
        $year = $data['year'] ?? '';
        $mileage = isset($data['mileage']) && $data['mileage'] !== ''
            ? number_format((int) $data['mileage'])
            : null;
        $fuel = self::fuelTypeOptions()[$data['fuel_type'] ?? ''] ?? null;
        $transmission = self::transmissionOptions()[$data['transmission'] ?? ''] ?? null;
        $color = $data['body_color'] ?? '';
        $body = self::bodyTypeOptions()[$data['body_type'] ?? ''] ?? ($data['body_type'] ?? '');
        $grade = $data['condition_grade'] ?? '';
        $inspection = $data['inspection_expiry'] ?? '';

        $lines = array_filter([
            trim("{$year}年式 {$make} {$model}です。"),
            $mileage ? "走行距離は {$mileage}km です。" : null,
            ($fuel || $transmission) ? trim(implode('、', array_filter([$fuel, $transmission]))).'。' : null,
            ($color || $body) ? trim("ボディカラーは {$color}".($body ? "、ボディタイプは {$body}" : '').'です。') : null,
            $grade ? "評価点は {$grade} です。" : null,
            $inspection ? "車検満了日は {$inspection} です。" : null,
            '店頭で実車をご確認いただけます。お気軽にお問い合わせください。',
        ]);

        return implode("\n", $lines);
    }

    public static function fuelTypes(): array
    {
        return array_keys(self::fuelTypeOptions());
    }

    public static function transmissions(): array
    {
        return array_keys(self::transmissionOptions());
    }

    public static function statuses(): array
    {
        return array_keys(self::statusOptions());
    }
}
