const fs = require('fs');

// 1. Update includes/footer.php with translation keys
let footer = fs.readFileSync('C:\\xampp\\htdocs\\ohana_beach\\includes\\footer.php', 'utf8');

const errKeysTr = `
          err_name: "Lütfen adınızı tam giriniz.",
          err_phone: "Geçerli 11 haneli bir telefon numarası giriniz.",
          err_date: "Lütfen tarih seçiniz.",
          err_time: "Lütfen saat seçiniz.",
          err_guests: "Kişi sayısı seçiniz.",
          err_seating: "Lütfen oturma tercihini seçiniz.",
          toast_success: "Rezervasyonunuz başarıyla alındı! Size en kısa sürede dönüş yapacağız.",
          toast_err_form: "Lütfen formdaki hataları düzeltin.",
          toast_err_server: "Sunucu ile iletişim kurulamadı. Lütfen tekrar deneyin.",
`;
const errKeysEn = `
          err_name: "Please enter your full name.",
          err_phone: "Please enter a valid 11-digit phone number.",
          err_date: "Please select a date.",
          err_time: "Please select a time.",
          err_guests: "Please select the number of guests.",
          err_seating: "Please select seating preference.",
          toast_success: "Your reservation has been received! We will get back to you shortly.",
          toast_err_form: "Please correct the errors in the form.",
          toast_err_server: "Could not communicate with the server. Please try again.",
`;
const errKeysRu = `
          err_name: "Пожалуйста, введите ваше полное имя.",
          err_phone: "Пожалуйста, введите действительный 11-значный номер телефона.",
          err_date: "Пожалуйста, выберите дату.",
          err_time: "Пожалуйста, выберите время.",
          err_guests: "Пожалуйста, выберите количество гостей.",
          err_seating: "Пожалуйста, выберите предпочтительные места.",
          toast_success: "Ваше бронирование принято! Мы свяжемся с вами в ближайшее время.",
          toast_err_form: "Пожалуйста, исправьте ошибки в форме.",
          toast_err_server: "Не удалось связаться с сервером. Пожалуйста, попробуйте еще раз.",
`;
const errKeysDe = `
          err_name: "Bitte geben Sie Ihren vollständigen Namen ein.",
          err_phone: "Bitte geben Sie eine gültige 11-stellige Telefonnummer ein.",
          err_date: "Bitte wählen Sie ein Datum aus.",
          err_time: "Bitte wählen Sie eine Zeit aus.",
          err_guests: "Bitte geben Sie die Anzahl der Gäste an.",
          err_seating: "Bitte wählen Sie den Sitzplatz aus.",
          toast_success: "Ihre Reservierung ist eingegangen! Wir werden uns in Kürze bei Ihnen melden.",
          toast_err_form: "Bitte korrigieren Sie die Fehler im Formular.",
          toast_err_server: "Konnte nicht mit dem Server kommunizieren. Bitte versuchen Sie es erneut.",
`;

// Also re-apply the missing keys from earlier that got lost when moving files
const missingKeysTr = `
          map_btn: "Haritada Göster",
          about_loc: "Oba, Alanya",
          rev_time_1: "1 hafta önce",
          rev_time_2: "3 hafta önce",
          rev_time_3: "1 ay önce",
          rev_time_4: "2 gün önce",
          rev_time_5: "2 hafta önce",
`;
const missingKeysEn = `
          map_btn: "Show on Map",
          about_loc: "Oba, Alanya",
          rev_time_1: "1 week ago",
          rev_time_2: "3 weeks ago",
          rev_time_3: "1 month ago",
          rev_time_4: "2 days ago",
          rev_time_5: "2 weeks ago",
`;
const missingKeysRu = `
          map_btn: "Показать на карте",
          about_loc: "Оба, Аланья",
          rev_time_1: "1 неделю назад",
          rev_time_2: "3 недели назад",
          rev_time_3: "1 месяц назад",
          rev_time_4: "2 дня назад",
          rev_time_5: "2 недели назад",
`;
const missingKeysDe = `
          map_btn: "Auf der Karte anzeigen",
          about_loc: "Oba, Alanya",
          rev_time_1: "vor 1 Woche",
          rev_time_2: "vor 3 Wochen",
          rev_time_3: "vor 1 Monat",
          rev_time_4: "vor 2 Tagen",
          rev_time_5: "vor 2 Wochen",
`;

footer = footer.replace(/(tr:\s*{.*?)(\n\s*},)/s, "$1\n" + errKeysTr + missingKeysTr + "$2");
footer = footer.replace(/(en:\s*{.*?)(\n\s*},)/s, "$1\n" + errKeysEn + missingKeysEn + "$2");
footer = footer.replace(/(ru:\s*{.*?)(\n\s*},)/s, "$1\n" + errKeysRu + missingKeysRu + "$2");
footer = footer.replace(/(de:\s*{.*?)(\n\s*},?)/s, "$1\n" + errKeysDe + missingKeysDe + "$2");

fs.writeFileSync('C:\\xampp\\htdocs\\ohana_beach\\includes\\footer.php', footer, 'utf8');


// 2. Update index.php with translation tags and AJAX translation logic
let indexPhp = fs.readFileSync('C:\\xampp\\htdocs\\ohana_beach\\index.php', 'utf8');

// A. Add missing data-i18n tags
indexPhp = indexPhp.replace(/<span class="block">\s*Deniz Kenarında\s*<\/span>/g, '<span class="block" data-i18n="atm_t1">Deniz Kenarında</span>');
indexPhp = indexPhp.replace(/<em class="text-sand-300">\s*Unutulmaz Anlar\s*<\/em>/g, '<em class="text-sand-300" data-i18n="atm_t2">Unutulmaz Anlar</em>');
indexPhp = indexPhp.replace(/<p\s+class="text-sm md:text-base text-white\/70 max-w-2xl mx-auto mt-4 leading-relaxed"\s*>\s*Oba sahilinin esintisi, gün batımının altın ışıkları ve\s*Akdeniz'in sonsuz mavisi.*?<\/p>/s, (match) => {
    if (match.includes('data-i18n')) return match;
    return match.replace('<p', '<p data-i18n="atm_desc"');
});
indexPhp = indexPhp.replace(/Haritada Göster <i class="ri-arrow-right-line/g, '<span data-i18n="map_btn">Haritada Göster</span> <i class="ri-arrow-right-line');
indexPhp = indexPhp.replace(/<div class="text-xs text-coral-500">\s*Oba, Alanya\s*<\/div>/g, '<div class="text-xs text-coral-500" data-i18n="about_loc">Oba, Alanya</div>');
indexPhp = indexPhp.replace(/<span class="block">\s*Tutkuyla\s*<\/span>/g, '<span class="block" data-i18n="about_t1">Tutkuyla</span>');
indexPhp = indexPhp.replace(/<p class="section-text">\s*Oba sahilinin büyüleyici atmosferini tabaklarınıza taşıyoruz.*?\s*benimsedik\.\s*<\/p>/s, (match) => {
    if (match.includes('data-i18n')) return match;
    return match.replace('<p class="section-text"', '<p class="section-text" data-i18n="about_d1"');
});
indexPhp = indexPhp.replace(/<p class="section-text">\s*Alanya'nın kalbinde hem modern hem de geleneksel bir lezzet\s*durağı yaratma hayaliyle.*?<\/p>/s, (match) => {
    if (match.includes('data-i18n')) return match;
    return match.replace('<p class="section-text"', '<p class="section-text" data-i18n="about_d2"');
});
indexPhp = indexPhp.replace(/<blockquote[^>]*>\s*"Mavinin her tonu, lezzetin her dokusuyla yanınızdayız."\s*<\/blockquote>/s, (match) => {
    if (match.includes('data-i18n')) return match;
    return match.replace('<blockquote', '<blockquote data-i18n="about_q"');
});
indexPhp = indexPhp.replace(/1 hafta önce/g, '<span data-i18n="rev_time_1">1 hafta önce</span>');
indexPhp = indexPhp.replace(/3 hafta önce/g, '<span data-i18n="rev_time_2">3 hafta önce</span>');
indexPhp = indexPhp.replace(/1 ay önce/g, '<span data-i18n="rev_time_3">1 ay önce</span>');
indexPhp = indexPhp.replace(/2 gün önce/g, '<span data-i18n="rev_time_4">2 gün önce</span>');
indexPhp = indexPhp.replace(/2 hafta önce/g, '<span data-i18n="rev_time_5">2 hafta önce</span>');

// B. Update AJAX logic to use i18n
// Replace showToast hardcoded strings and errSpan strings
indexPhp = indexPhp.replace(
    "showToast('Rezervasyonunuz başarıyla alındı! Size en kısa sürede dönüş yapacağız.', 'success');",
    "showToast(i18n[currentLang]['toast_success'] || 'Rezervasyonunuz başarıyla alındı!', 'success');"
);
indexPhp = indexPhp.replace(
    "showToast('Lütfen formdaki hataları düzeltin.', 'error');",
    "showToast(i18n[currentLang]['toast_err_form'] || 'Lütfen formdaki hataları düzeltin.', 'error');"
);
indexPhp = indexPhp.replace(
    "showToast('Sunucu ile iletişim kurulamadı. Lütfen tekrar deneyin.', 'error');",
    "showToast(i18n[currentLang]['toast_err_server'] || 'Sunucu ile iletişim kurulamadı.', 'error');"
);

indexPhp = indexPhp.replace(
    "errSpan.innerText = message;",
    "errSpan.innerText = i18n[currentLang][message] || message;"
);

// Also need to make sure currentLang is accessible to this script block.
// currentLang is declared as 'let currentLang = localStorage.getItem("ohana_lang") || "tr";' in footer.php, so it is global.

fs.writeFileSync('C:\\xampp\\htdocs\\ohana_beach\\index.php', indexPhp, 'utf8');
console.log('Fixed translations on validation and tags');
