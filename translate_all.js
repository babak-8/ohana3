const fs = require('fs');

const path = 'C:\\Users\\ASUS\\.gemini\\antigravity\\scratch\\ohana_beach\\index.html';
let html = fs.readFileSync(path, 'utf8');

const replacements = [
  // Stats
  { text: 'Kuruluş', key: 'hero_est', tr: 'Kuruluş', en: 'Established', ru: 'Основан', de: 'Gegründet' },
  // Why Us
  { text: 'Neden Biz?', key: 'why_tag', tr: 'Neden Biz?', en: 'Why Us?', ru: 'Почему мы?', de: 'Warum wir?' },
  { text: 'Fark Yaratan', key: 'why_t1', tr: 'Fark Yaratan', en: 'Making a', ru: 'Делающие', de: 'Einen' },
  { text: 'Tazelik &amp; Kalite', key: 'why_f1', tr: 'Tazelik & Kalite', en: 'Freshness & Quality', ru: 'Свежесть и качество', de: 'Frische & Qualität' },
  { text: 'Mutfağımızda kullanılan her malzeme, mevsiminde ve en taze', isMultiLine: true, key: 'why_d1', tr: 'Mutfağımızda kullanılan her malzeme, mevsiminde ve en taze haliyle özenle seçilir. Lezzette asla taviz vermeyiz.', en: 'Every ingredient used in our kitchen is carefully selected in season and in its freshest form. We never compromise on taste.', ru: 'Каждый ингредиент, используемый на нашей кухне, тщательно отбирается в сезон и в самом свежем виде. Мы никогда не идем на компромисс во вкусе.', de: 'Jede Zutat, die in unserer Küche verwendet wird, wird sorgfältig der Saison entsprechend und in ihrer frischesten Form ausgewählt. Beim Geschmack gehen wir keine Kompromisse ein.' },
  { text: 'Zengin Menü', key: 'why_f2', tr: 'Zengin Menü', en: 'Rich Menu', ru: 'Богатое меню', de: 'Reichhaltiges Menü' },
  { text: 'Dünya mutfağından seçkin lezzetler, taze deniz ürünleri ve', isMultiLine: true, key: 'why_d2', tr: 'Dünya mutfağından seçkin lezzetler, taze deniz ürünleri ve yöresel tatlarla her damak tadına hitap ediyoruz.', en: 'We appeal to every palate with outstanding flavors from world cuisine, fresh seafood and local tastes.', ru: 'Мы удовлетворяем любой вкус выдающимися блюдами мировой кухни, свежими морепродуктами и местными деликатесами.', de: 'Mit herausragenden Aromen der Weltküche, frischen Meeresfrüchten und lokalen Spezialitäten sprechen wir jeden Gaumen an.' },
  { text: 'Eşsiz Atmosfer', key: 'why_f3', tr: 'Eşsiz Atmosfer', en: 'Unique Atmosphere', ru: 'Уникальная атмосфера', de: 'Einzigartige Atmosphäre' },
  { text: 'Oba sahilinin esintisi eşliğinde, gün batımını izlerken', isMultiLine: true, key: 'why_d3', tr: 'Oba sahilinin esintisi eşliğinde, gün batımını izlerken yemeğinizi yiyebileceğiniz huzurlu bir ortam.', en: 'A peaceful environment where you can have your meal while watching the sunset, accompanied by the breeze of Oba beach.', ru: 'Умиротворяющая атмосфера, где вы можете пообедать, любуясь закатом под бриз пляжа Оба.', de: 'Eine friedliche Umgebung, in der Sie Ihr Essen genießen können, während Sie den Sonnenuntergang beobachten, begleitet von der Brise des Strandes von Oba.' },
  { text: 'Profesyonel Hizmet', key: 'why_f4', tr: 'Profesyonel Hizmet', en: 'Professional Service', ru: 'Профессиональное обслуживание', de: 'Professioneller Service' },
  { text: 'Deneyimli ekibimizle kendinizi evinizde hissetmeniz için her', isMultiLine: true, key: 'why_d4', tr: 'Deneyimli ekibimizle kendinizi evinizde hissetmeniz için her detay titizlikle planlanır.', en: 'Every detail is meticulously planned with our experienced team to make you feel at home.', ru: 'Каждая деталь тщательно продумана нашей опытной командой, чтобы вы чувствовали себя как дома.', de: 'Jedes Detail wird mit unserem erfahrenen Team sorgfältig geplant, damit Sie sich wie zu Hause fühlen.' },
  // Atmosphere items
  { text: 'Gün Batımı Terası', key: 'atm_i1', tr: 'Gün Batımı Terası', en: 'Sunset Terrace', ru: 'Терраса на закате', de: 'Sonnenuntergangsterrasse' },
  { text: 'Romantik Akşamlar', key: 'atm_i2', tr: 'Romantik Akşamlar', en: 'Romantic Evenings', ru: 'Романтические вечера', de: 'Romantische Abende' },
  { text: 'Deniz Manzarası', key: 'atm_i3', tr: 'Deniz Manzarası', en: 'Sea View', ru: 'Вид на море', de: 'Meerblick' },
  { text: 'Canlı Müzik Geceleri', key: 'atm_i4', tr: 'Canlı Müzik Geceleri', en: 'Live Music Nights', ru: 'Вечера живой музыки', de: 'Live-Musik-Nächte' },
  { text: 'Özel Bar &amp; Kokteyl', key: 'atm_i5', tr: 'Özel Bar & Kokteyl', en: 'Special Bar & Cocktails', ru: 'Специальный бар и коктейли', de: 'Spezielle Bar & Cocktails' },
  // Reviews
  { text: 'Güveni', key: 'rev_t3', tr: 'Güveni', en: 'Trust', ru: 'Доверие', de: 'Vertrauen' },
  { text: 'Misafir Yorumları', key: 'rev_tag', tr: 'Misafir Yorumları', en: 'Guest Reviews', ru: 'Отзывы гостей', de: 'Gästebewertungen' },
  { text: "Google'da Değerlendirme", key: 'rev_google', tr: "Google'da Değerlendirme", en: 'Rating on Google', ru: 'Оценка в Google', de: 'Bewertung auf Google' },
  { text: 'Oba Sahilinde Bizi Bulun', key: 'map_find', tr: 'Oba Sahilinde Bizi Bulun', en: 'Find Us at Oba Beach', ru: 'Найдите нас на пляже Оба', de: 'Finden Sie uns am Strand von Oba' },
  { text: 'Oba, Alanya/Antalya', key: 'map_addr', tr: 'Oba, Alanya/Antalya', en: 'Oba, Alanya/Antalya', ru: 'Оба, Аланья/Анталья', de: 'Oba, Alanya/Antalya' },
  
  // Existing keys missing in HTML
  { text: 'Steakler &amp; Izgara', key: 'cat_steak' },
  { text: 'Deniz Ürünleri', key: 'cat_deniz' },
  { text: 'Burger &amp; Pizza', key: 'cat_burger' },
  { text: 'Türk Mutfağı', key: 'cat_turk' },
  { text: 'Hakkımızda', key: 'nav_about' },
  { text: 'Atmosfer', key: 'nav_atm' },
  { text: 'Yorumlar', key: 'nav_rev' },
  { text: 'Rezervasyon', key: 'nav_res' },
  { text: 'Masa Ayırt', key: 'btn_res' },
  { text: 'OHANA BEACH RESTAURANT', key: 'ft_brand', tr: 'OHANA BEACH RESTAURANT', en: 'OHANA BEACH RESTAURANT', ru: 'OHANA BEACH RESTAURANT', de: 'OHANA BEACH RESTAURANT' },
  { text: 'Hikâyemiz', key: 'about_tag' },
  { text: 'Hizmet', key: 'about_t2' },
  { text: 'Bizi Ziyaret Edin', key: 'btn_visit' }
];

let newKeysTr = [];
let newKeysEn = [];
let newKeysRu = [];
let newKeysDe = [];

replacements.forEach(r => {
  if (r.tr) {
    newKeysTr.push(`          ${r.key}: "${r.tr.replace(/"/g, '\\"')}",`);
    newKeysEn.push(`          ${r.key}: "${r.en.replace(/"/g, '\\"')}",`);
    newKeysRu.push(`          ${r.key}: "${r.ru.replace(/"/g, '\\"')}",`);
    newKeysDe.push(`          ${r.key}: "${r.de.replace(/"/g, '\\"')}",`);
  }

  if (r.isMultiLine) {
    let esc = r.text.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&');
    let regex = new RegExp(`(<[^>]+)>\\s*${esc}.*?<`, 'gsi');
    html = html.replace(regex, (match, p1) => {
      if (p1.includes('data-i18n')) return match;
      return match.replace(p1, p1 + ` data-i18n="${r.key}"`);
    });
  } else {
    let esc = r.text.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&');
    let regex = new RegExp(`(<[^>]+)>\\s*${esc}\\s*<`, 'gs');
    html = html.replace(regex, (match, p1) => {
      if (p1.includes('data-i18n')) return match;
      return match.replace(p1, p1 + ` data-i18n="${r.key}"`);
    });
  }
});

html = html.replace(/<p class="text-sm md:text-base text-coral-600 leading-relaxed">\s*Oba sahilinin büyüleyici atmosferini tabaklarınıza.*?<\/p>/s, (match) => {
  if (match.includes('data-i18n')) return match;
  return match.replace('<p class="', '<p data-i18n="about_d1" class="');
});
html = html.replace(/<blockquote class="text-lg md:text-xl font-display italic text-coral-500 my-6 pl-4 border-l-2 border-coral-400">\s*"Mavinin her tonu.*?<\/blockquote>/s, (match) => {
  if (match.includes('data-i18n')) return match;
  return match.replace('<blockquote class="', '<blockquote data-i18n="about_q" class="');
});
html = html.replace(/<p class="text-sm md:text-base text-coral-600 leading-relaxed">\s*Alanya'nın kalbinde hem modern.*?<\/p>/s, (match) => {
  if (match.includes('data-i18n')) return match;
  return match.replace('<p class="', '<p data-i18n="about_d2" class="');
});

if (newKeysTr.length > 0) {
  html = html.replace(/(tr:\s*{.*?)(\n\s*},)/s, "$1\n" + newKeysTr.join('\n') + "$2");
  html = html.replace(/(en:\s*{.*?)(\n\s*},)/s, "$1\n" + newKeysEn.join('\n') + "$2");
  html = html.replace(/(ru:\s*{.*?)(\n\s*},)/s, "$1\n" + newKeysRu.join('\n') + "$2");
  html = html.replace(/(de:\s*{.*?)(\n\s*},?)/s, "$1\n" + newKeysDe.join('\n') + "$2");
}

fs.writeFileSync(path, html, 'utf8');
console.log('done');
