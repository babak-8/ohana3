const fs = require('fs');

const path = 'C:\\Users\\ASUS\\Desktop\\ohana_beach\\index.html';
const html = fs.readFileSync(path, 'utf8');

// Find the end of </nav>
const navEndIndex = html.indexOf('</nav>') + 6;
const headerContent = html.substring(0, navEndIndex);

// Find the start of the footer
const footerStartIndex = html.indexOf('<footer\r\n          id="contact"');
let footerStart = footerStartIndex;
if(footerStart === -1) {
    footerStart = html.indexOf('<footer');
}

let mainContent = html.substring(navEndIndex, footerStart);
const footerContent = html.substring(footerStart);

// Let's modify the form in mainContent
mainContent = mainContent.replace('<form data-readdy-form="ohana-reservation">', '<form action="process_reservation.php" method="POST">');

// Update phone validation
mainContent = mainContent.replace(
    'type="tel"\r\n                      name="phone"',
    'type="tel"\r\n                      name="phone"\r\n                      pattern="[0-9]{11}"\r\n                      minlength="11"\r\n                      maxlength="11"\r\n                      oninput="this.value = this.value.replace(/[^0-9]/g, \'\');"\r\n                      title="Lütfen 11 haneli telefon numaranızı girin (Örn: 05551234567)"'
);

// Fallback if the newline format is different
mainContent = mainContent.replace(
    'type="tel"\n                      name="phone"',
    'type="tel"\n                      name="phone"\n                      pattern="[0-9]{11}"\n                      minlength="11"\n                      maxlength="11"\n                      oninput="this.value = this.value.replace(/[^0-9]/g, \'\');"\n                      title="Lütfen 11 haneli telefon numaranızı girin (Örn: 05551234567)"'
);


fs.writeFileSync('C:\\Users\\ASUS\\Desktop\\ohana_beach\\includes\\header.php', headerContent);
fs.writeFileSync('C:\\Users\\ASUS\\Desktop\\ohana_beach\\includes\\footer.php', footerContent);

const indexPhpContent = `<?php include 'includes/header.php'; ?>\n${mainContent}\n<?php include 'includes/footer.php'; ?>`;

fs.writeFileSync('C:\\Users\\ASUS\\Desktop\\ohana_beach\\index.php', indexPhpContent);

console.log('Split and update successful');
