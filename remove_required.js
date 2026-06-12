const fs = require('fs');

const path = 'C:\\Users\\ASUS\\Desktop\\ohana_beach\\index.php';
let html = fs.readFileSync(path, 'utf8');

// Remove all required attributes from inputs/selects in the form
html = html.replace(/\s*required\s*/g, ' ');

// Change guests input to type="text" to remove spin buttons, and use JS to force numbers only
html = html.replace('type="number"\r\n                      name="guests"', 'type="text"\r\n                      name="guests"\r\n                      oninput="this.value = this.value.replace(/[^0-9]/g, \'\');"');
html = html.replace('type="number"\n                      name="guests"', 'type="text"\n                      name="guests"\n                      oninput="this.value = this.value.replace(/[^0-9]/g, \'\');"');

fs.writeFileSync(path, html, 'utf8');
console.log('Fixed required and guests type');
