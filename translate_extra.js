const fs = require('fs');

const path = 'C:\\Users\\ASUS\\.gemini\\antigravity\\scratch\\ohana_beach\\index.html';
let html = fs.readFileSync(path, 'utf8');

// 1. Atmosphere Headers & Desc
html = html.replace(/<span class="block">\s*Deniz Kenarında\s*<\/span>/g, '<span class="block" data-i18n="atm_t1">Deniz Kenarında</span>');
html = html.replace(/<em class="text-sand-300">\s*Unutulmaz Anlar\s*<\/em>/g, '<em class="text-sand-300" data-i18n="atm_t2">Unutulmaz Anlar</em>');
html = html.replace(/<p\s+class="text-sm md:text-base text-white\/70 max-w-2xl mx-auto mt-4 leading-relaxed"\s*>\s*Oba sahilinin esintisi, gün batımının altın ışıkları ve\s*Akdeniz'in sonsuz mavisi.*?<\/p>/s, (match) => {
    if (match.includes('data-i18n')) return match;
    return match.replace('<p', '<p data-i18n="atm_desc"');
});

// 2. Map Button
html = html.replace(/Haritada Göster <i class="ri-arrow-right-line/g, '<span data-i18n="map_btn">Haritada Göster</span> <i class="ri-arrow-right-line');

// 3. About Us location overlay
html = html.replace(/<div class="text-xs text-coral-500">\s*Oba, Alanya\s*<\/div>/g, '<div class="text-xs text-coral-500" data-i18n="about_loc">Oba, Alanya</div>');

// 4. About Us Missing Tags (from earlier)
html = html.replace(/<span class="block">\s*Tutkuyla\s*<\/span>/g, '<span class="block" data-i18n="about_t1">Tutkuyla</span>');
html = html.replace(/<p class="section-text">\s*Oba sahilinin büyüleyici atmosferini tabaklarınıza taşıyoruz.*?\s*benimsedik\.\s*<\/p>/s, (match) => {
    if (match.includes('data-i18n')) return match;
    return match.replace('<p class="section-text"', '<p class="section-text" data-i18n="about_d1"');
});
html = html.replace(/<p class="section-text">\s*Alanya'nın kalbinde hem modern hem de geleneksel bir lezzet\s*durağı yaratma hayaliyle.*?<\/p>/s, (match) => {
    if (match.includes('data-i18n')) return match;
    return match.replace('<p class="section-text"', '<p class="section-text" data-i18n="about_d2"');
});
html = html.replace(/<blockquote[^>]*>\s*"Mavinin her tonu, lezzetin her dokusuyla yanınızdayız."\s*<\/blockquote>/s, (match) => {
    if (match.includes('data-i18n')) return match;
    return match.replace('<blockquote', '<blockquote data-i18n="about_q"');
});

// 5. Review Dates
html = html.replace(/1 hafta önce/g, '<span data-i18n="rev_time_1">1 hafta önce</span>');
html = html.replace(/3 hafta önce/g, '<span data-i18n="rev_time_2">3 hafta önce</span>');
html = html.replace(/1 ay önce/g, '<span data-i18n="rev_time_3">1 ay önce</span>');
html = html.replace(/2 gün önce/g, '<span data-i18n="rev_time_4">2 gün önce</span>');
html = html.replace(/2 hafta önce/g, '<span data-i18n="rev_time_5">2 hafta önce</span>');

const newKeysTr = `
          map_btn: "Haritada Göster",
          about_loc: "Oba, Alanya",
          rev_time_1: "1 hafta önce",
          rev_time_2: "3 hafta önce",
          rev_time_3: "1 ay önce",
          rev_time_4: "2 gün önce",
          rev_time_5: "2 hafta önce",
`;

const newKeysEn = `
          map_btn: "Show on Map",
          about_loc: "Oba, Alanya",
          rev_time_1: "1 week ago",
          rev_time_2: "3 weeks ago",
          rev_time_3: "1 month ago",
          rev_time_4: "2 days ago",
          rev_time_5: "2 weeks ago",
`;

const newKeysRu = `
          map_btn: "Показать на карте",
          about_loc: "Оба, Аланья",
          rev_time_1: "1 неделю назад",
          rev_time_2: "3 недели назад",
          rev_time_3: "1 месяц назад",
          rev_time_4: "2 дня назад",
          rev_time_5: "2 недели назад",
`;

const newKeysDe = `
          map_btn: "Auf der Karte anzeigen",
          about_loc: "Oba, Alanya",
          rev_time_1: "vor 1 Woche",
          rev_time_2: "vor 3 Wochen",
          rev_time_3: "vor 1 Monat",
          rev_time_4: "vor 2 Tagen",
          rev_time_5: "vor 2 Wochen",
`;

html = html.replace(/(tr:\s*{.*?)(\n\s*},)/s, "$1\n" + newKeysTr + "$2");
html = html.replace(/(en:\s*{.*?)(\n\s*},)/s, "$1\n" + newKeysEn + "$2");
html = html.replace(/(ru:\s*{.*?)(\n\s*},)/s, "$1\n" + newKeysRu + "$2");
html = html.replace(/(de:\s*{.*?)(\n\s*},?)/s, "$1\n" + newKeysDe + "$2");

fs.writeFileSync(path, html, 'utf8');
console.log('done');
