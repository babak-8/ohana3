const fs = require('fs');

const html = fs.readFileSync('C:\\Users\\ASUS\\.gemini\\antigravity\\scratch\\ohana_beach\\index.html', 'utf8');

// Regex to find tags that have text but NO data-i18n attribute
let matches = [];
let regex = /<([a-zA-Z0-9]+)([^>]*)>([^<]+)<\/\1>/g;
let m;
while ((m = regex.exec(html)) !== null) {
    let tag = m[1];
    let attrs = m[2];
    let text = m[3].trim();
    
    // Ignore script, style, etc.
    if (['script', 'style', 'title', 'i'].includes(tag.toLowerCase())) continue;
    
    // Ignore empty or very short text
    if (text.length < 2) continue;
    
    // If it already has data-i18n, skip it
    if (attrs.includes('data-i18n')) continue;
    
    matches.push({tag, text, attrs});
}

console.log("Missing data-i18n:");
matches.forEach(m => {
    console.log(`[${m.tag}] ${m.text}`);
});
