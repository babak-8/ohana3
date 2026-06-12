const fs = require('fs');

const path = 'C:\\Users\\ASUS\\Desktop\\ohana_beach\\index.php';
let html = fs.readFileSync(path, 'utf8');

// The file was mangled. I'll just restore the time input and the guests section
// It deleted:
//                    />
//                  </div>
//                </div>
//                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
//                  <div>
//                    <label class="block text-xs font-medium text-coral-700 mb-1 ml-1" data-i18n="form_p1">Kişi Sayısı</label>
//                    ... (deleted)
//                  <div>

const fixStr = `                    />
                  </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                  <div>
                    <label class="block text-xs font-medium text-coral-700 mb-1 ml-1" data-i18n="form_p1">Kişi Sayısı</label>
                    <input
                      type="number"
                      name="guests"
                      required
                      min="1"
                      placeholder="Kişi Sayısı (Örn: 2)"
                      class="w-full px-4 py-2.5 rounded-lg border border-coral-200 text-sm focus:ring-2 focus:ring-coral-400/20 min-h-[44px]"
                    />
                  </div>
                  <div>
                    <label class="block text-xs font-medium text-coral-700 mb-1 ml-1" data-i18n="form_s1">Oturma Tercihi</label>`;

html = html.replace('type="time"\n                      name="time"\n                    <label class="block text-xs font-medium text-coral-700 mb-1 ml-1" data-i18n="form_s1">Oturma Tercihi</label>', 'type="time"\n                      name="time"\n' + fixStr);
html = html.replace('type="time"\r\n                      name="time"\r\n                    <label class="block text-xs font-medium text-coral-700 mb-1 ml-1" data-i18n="form_s1">Oturma Tercihi</label>', 'type="time"\r\n                      name="time"\r\n' + fixStr);

fs.writeFileSync(path, html, 'utf8');
console.log('Fixed');
