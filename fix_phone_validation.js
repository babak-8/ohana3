const fs = require('fs');
const path = 'C:\\xampp\\htdocs\\ohana_beach\\index.php';
let html = fs.readFileSync(path, 'utf8');

// Replace the phone input block to remove pattern, minlength and title
html = html.replace(
    'name="phone"\r\n                      pattern="[0-9]{11}"\r\n                      minlength="11"\r\n                      maxlength="11"\r\n                      oninput="this.value = this.value.replace(/[^0-9]/g, \'\');"\r\n                      title="Lütfen 11 haneli telefon numaranızı girin (Örn: 05551234567)"',
    'name="phone"\r\n                      maxlength="11"\r\n                      oninput="this.value = this.value.replace(/[^0-9]/g, \'\');"'
);

// Fallback for different newlines
html = html.replace(
    'name="phone"\n                      pattern="[0-9]{11}"\n                      minlength="11"\n                      maxlength="11"\n                      oninput="this.value = this.value.replace(/[^0-9]/g, \'\');"\n                      title="Lütfen 11 haneli telefon numaranızı girin (Örn: 05551234567)"',
    'name="phone"\n                      maxlength="11"\n                      oninput="this.value = this.value.replace(/[^0-9]/g, \'\');"'
);

fs.writeFileSync(path, html, 'utf8');
console.log('Fixed phone input attributes');
