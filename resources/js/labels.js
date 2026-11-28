const makes = {
  Toyota: 'トヨタ', Honda: 'ホンダ', Nissan: '日産', Mazda: 'マツダ',
  Subaru: 'スバル', Suzuki: 'スズキ', Daihatsu: 'ダイハツ', Mitsubishi: '三菱',
  Lexus: 'レクサス', Isuzu: 'いすゞ', Hino: '日野', Other: 'その他',
}

export function makeLabel(make, locale = 'ja') {
  if (locale === 'en') return make
  return makes[make] ?? make
}

const bodies = {
  Sedan: 'セダン',
  SUV: 'SUV',
  Kei: '軽自動車',
  Minivan: 'ミニバン',
  Hatchback: 'ハッチバック',
  Coupe: 'クーペ',
  'Truck/Van': 'トラック / バン',
  Convertible: 'オープン',
  Other: 'その他',
}

export function bodyLabel(body, locale = 'ja') {
  if (locale === 'en') return body
  return bodies[body] ?? body
}
