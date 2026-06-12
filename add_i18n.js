const fs = require('fs');

const path = 'C:\\Users\\ASUS\\.gemini\\antigravity\\scratch\\ohana_beach\\index.html';
let html = fs.readFileSync(path, 'utf8');

html = html.replace(/>Steakler &amp; Izgara</g, ' data-i18n="cat_steak">Steakler &amp; Izgara<');
html = html.replace(/>Deniz Ürünleri</g, ' data-i18n="cat_deniz">Deniz Ürünleri<');
html = html.replace(/>Burger &amp; Pizza</g, ' data-i18n="cat_burger">Burger &amp; Pizza<');
html = html.replace(/>Türk Mutfağı</g, ' data-i18n="cat_turk">Türk Mutfağı<');

html = html.replace(/(<button[^>]+data-target="#about"[^>]*)>/g, '$1 data-i18n="nav_about">');
html = html.replace(/(<button[^>]+data-target="#atmosphere"[^>]*)>/g, '$1 data-i18n="nav_atm">');
html = html.replace(/(<button[^>]+data-target="#reviews"[^>]*)>/g, '$1 data-i18n="nav_rev">');
html = html.replace(/(<button[^>]+data-target="#reservation"[^>]*)>/g, '$1 data-i18n="nav_res">');

html = html.replace(/<p class="text-sm text-coral-700 leading-relaxed mb-4">\s*Tutkuyla hizmet, lezzetle buluşan bir deneyim.*?<\/p>/s, "<p class=\"text-sm text-coral-700 leading-relaxed mb-4\" data-i18n=\"ft_desc_long\">Tutkuyla hizmet, lezzetle buluşan bir deneyim. Oba Alanya'da, Akdeniz'in büyüleyici atmosferinde sizinle buluşuyoruz.</p>");
html = html.replace(/<h4\s*class="font-display text-sm font-semibold text-coral-950 mb-4"\s*>\s*İletişim\s*<\/h4>/, "<h4 class=\"font-display text-sm font-semibold text-coral-950 mb-4\" data-i18n=\"ft_contact\">İletişim</h4>");
html = html.replace(/<span class="text-sm text-coral-700">Her Gün Açık<\/span>/g, "<span class=\"text-sm text-coral-700\" data-i18n=\"ft_open\">Her Gün Açık</span>");
html = html.replace(/<span class="text-sm text-coral-700"\s*>\s*Her Gün Açık · 00:00'a Kadar\s*<\/span>/, "<span class=\"text-sm text-coral-700\" data-i18n=\"res_hours_v\">Her Gün Açık · 00:00'a Kadar</span>");
html = html.replace(/<p class="text-xs text-coral-600">\s*© OHANA BEACH RESTAURANT. Tüm hakları saklıdır.\s*<\/p>/, "<p class=\"text-xs text-coral-600\" data-i18n=\"ft_rights\">© OHANA BEACH RESTAURANT. Tüm hakları saklıdır.</p>");

const newKeysTr = `
          form_name_label: "Adınız",
          form_phone_label: "Telefon",
          form_date_label: "Tarih",
          form_time_label: "Saat",
          form_notes_label: "Notlar (İsteğe Bağlı)",
          form_p1_opt: "Seçiniz",
          form_s1_opt: "Seçiniz",
          cat_turk: "Türk Mutfağı",
          ft_desc_long: "Tutkuyla hizmet, lezzetle buluşan bir deneyim. Oba Alanya'da, Akdeniz'in büyüleyici atmosferinde sizinle buluşuyoruz.",
          ft_contact: "İletişim",
          ft_open: "Her Gün Açık",
          ft_rights: "© OHANA BEACH RESTAURANT. Tüm hakları saklıdır.",
`;

const newKeysEn = `
          form_name_label: "Name",
          form_phone_label: "Phone",
          form_date_label: "Date",
          form_time_label: "Time",
          form_notes_label: "Notes (Optional)",
          form_p1_opt: "Select",
          form_s1_opt: "Select",
          cat_turk: "Turkish Cuisine",
          ft_desc_long: "Experience meeting passion and taste. We meet you in the enchanting atmosphere of the Mediterranean in Oba Alanya.",
          ft_contact: "Contact",
          ft_open: "Open Every Day",
          ft_rights: "© OHANA BEACH RESTAURANT. All rights reserved.",
`;

const newKeysRu = `
          form_name_label: "Имя",
          form_phone_label: "Телефон",
          form_date_label: "Дата",
          form_time_label: "Время",
          form_notes_label: "Заметки (необязательно)",
          form_p1_opt: "Выбрать",
          form_s1_opt: "Выбрать",
          cat_turk: "Турецкая кухня",
          ft_desc_long: "Опыт, где страсть встречается со вкусом. Мы ждем вас в очаровательной атмосфере Средиземноморья в Оба Алания.",
          ft_contact: "Контакты",
          ft_open: "Открыто каждый день",
          ft_rights: "© OHANA BEACH RESTAURANT. Все права защищены.",
`;

const newKeysDe = `
          form_name_label: "Name",
          form_phone_label: "Telefon",
          form_date_label: "Datum",
          form_time_label: "Uhrzeit",
          form_notes_label: "Notizen (Optional)",
          form_p1_opt: "Auswählen",
          form_s1_opt: "Auswählen",
          cat_turk: "Türkische Küche",
          ft_desc_long: "Ein Erlebnis, bei dem Leidenschaft auf Geschmack trifft. Wir treffen Sie in der bezaubernden Atmosphäre des Mittelmeers in Oba Alanya.",
          ft_contact: "Kontakt",
          ft_open: "Jeden Tag geöffnet",
          ft_rights: "© OHANA BEACH RESTAURANT. Alle Rechte vorbehalten.",
`;

html = html.replace(/(tr:\s*{.*?)(\n\s*},)/s, "$1" + newKeysTr + "$2");
html = html.replace(/(en:\s*{.*?)(\n\s*},)/s, "$1" + newKeysEn + "$2");
html = html.replace(/(ru:\s*{.*?)(\n\s*},)/s, "$1" + newKeysRu + "$2");
html = html.replace(/(de:\s*{.*?)(\n\s*},?)/s, "$1" + newKeysDe + "$2");

fs.writeFileSync(path, html, 'utf8');
console.log('done');
