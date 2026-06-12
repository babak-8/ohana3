const fs = require('fs');

const path = 'C:\\Users\\ASUS\\.gemini\\antigravity\\scratch\\ohana_beach\\index.html';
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

const mainContent = html.substring(navEndIndex, footerStart);
const footerContent = html.substring(footerStart);

fs.writeFileSync('C:\\Users\\ASUS\\.gemini\\antigravity\\scratch\\ohana_beach\\includes\\header.php', headerContent);
fs.writeFileSync('C:\\Users\\ASUS\\.gemini\\antigravity\\scratch\\ohana_beach\\includes\\footer.php', footerContent);

const indexPhpContent = `<?php include 'includes/header.php'; ?>
${mainContent}
<?php include 'includes/footer.php'; ?>`;

fs.writeFileSync('C:\\Users\\ASUS\\.gemini\\antigravity\\scratch\\ohana_beach\\index.php', indexPhpContent);

console.log('Split successful');
