const fs = require('fs');
const path = 'C:\\xampp\\htdocs\\ohana_beach\\index.php';
let html = fs.readFileSync(path, 'utf8');

// 1. Add ID to the form to easily select it
html = html.replace('<form action="process_reservation.php" method="POST">', '<form id="reservation-form">');

// 2. Add error spans to inputs
const addErrorSpan = (name) => {
    const regex = new RegExp(`name="${name}"([^>]*>)(?!\\s*<span class="error-text)`);
    html = html.replace(regex, `name="${name}"$1\n                    <span class="error-text hidden text-red-500 text-xs mt-1" id="err-${name}"></span>`);
};

addErrorSpan('name');
addErrorSpan('phone');
addErrorSpan('date');
addErrorSpan('time');
addErrorSpan('guests');
addErrorSpan('seating');

// 3. Add Toast Notification HTML and JS to the footer or before </body>
const toastHtml = `
    <!-- Toast Notification -->
    <div id="toast-container" class="fixed bottom-4 right-4 z-50 flex flex-col gap-2"></div>

    <script>
    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        toast.className = \`px-6 py-3 rounded-lg shadow-lg text-sm font-medium text-white transition-all duration-300 transform translate-y-full opacity-0 \${type === 'success' ? 'bg-green-500' : 'bg-red-500'}\`;
        toast.innerText = message;
        container.appendChild(toast);
        
        // Animate in
        setTimeout(() => {
            toast.classList.remove('translate-y-full', 'opacity-0');
        }, 10);
        
        // Remove after 3 seconds
        setTimeout(() => {
            toast.classList.add('translate-y-full', 'opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    document.getElementById('reservation-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Reset errors
        document.querySelectorAll('.error-text').forEach(el => {
            el.classList.add('hidden');
            el.innerText = '';
        });
        document.querySelectorAll('input, select').forEach(el => {
            el.classList.remove('border-red-500');
        });

        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerText;
        submitBtn.innerText = 'Gönderiliyor...';
        submitBtn.disabled = true;

        fetch('process_reservation.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                showToast('Rezervasyonunuz başarıyla alındı! Size en kısa sürede dönüş yapacağız.', 'success');
                this.reset();
            } else if (data.status === 'error') {
                showToast('Lütfen formdaki hataları düzeltin.', 'error');
                for (const [field, message] of Object.entries(data.errors)) {
                    const errSpan = document.getElementById('err-' + field);
                    const inputField = this.querySelector(\`[name="\${field}"]\`);
                    if (errSpan && inputField) {
                        errSpan.innerText = message;
                        errSpan.classList.remove('hidden');
                        inputField.classList.add('border-red-500');
                    }
                }
            }
        })
        .catch(err => {
            showToast('Sunucu ile iletişim kurulamadı. Lütfen tekrar deneyin.', 'error');
            console.error(err);
        })
        .finally(() => {
            submitBtn.innerText = originalText;
            submitBtn.disabled = false;
        });
    });
    </script>
`;

if (!html.includes('id="toast-container"')) {
    // Insert before include footer or before closing tag
    html = html.replace('<?php include \'includes/footer.php\'; ?>', toastHtml + '\n<?php include \'includes/footer.php\'; ?>');
}

fs.writeFileSync(path, html, 'utf8');
console.log('Index updated with AJAX and Toast');
