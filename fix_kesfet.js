const fs = require('fs');
const path = 'C:\\xampp\\htdocs\\ohana_beach\\includes\\footer.php';
let html = fs.readFileSync(path, 'utf8');

// The file might contain Keşfet or Kefet
html = html.replace(/<h4\s*class="font-display text-sm font-semibold text-coral-950 mb-4"\s*>\s*(Keşfet|Kefet)\s*<\/h4>/, 
`<h4 class="font-display text-sm font-semibold text-coral-950 mb-4" data-i18n="ft_exp">Keşfet</h4>`);

fs.writeFileSync(path, html, 'utf8');
console.log('Fixed Keşfet heading');
