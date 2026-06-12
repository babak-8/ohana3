const fs = require('fs');

const path = 'C:\\xampp\\htdocs\\ohana_beach\\index.php';
let html = fs.readFileSync(path, 'utf8');

const newScript = `<script>
    // Premium Toast Notification
    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        
        // Setup icons and colors
        const isSuccess = type === 'success';
        const bgColor = isSuccess ? 'bg-green-50/90' : 'bg-red-50/90';
        const borderColor = isSuccess ? 'border-green-200' : 'border-red-200';
        const textColor = isSuccess ? 'text-green-800' : 'text-red-800';
        const icon = isSuccess 
            ? '<i class="ri-checkbox-circle-fill text-green-500 text-xl"></i>' 
            : '<i class="ri-error-warning-fill text-red-500 text-xl"></i>';

        toast.className = \`flex items-center gap-3 px-5 py-4 rounded-xl shadow-[0_8px_30px_rgb(0,0,0,0.12)] border \${borderColor} \${bgColor} backdrop-blur-md \${textColor} text-sm font-medium transition-all duration-500 transform translate-y-full opacity-0\`;
        toast.innerHTML = \`\${icon} <span>\${message}</span>\`;
        
        container.appendChild(toast);
        
        // Animate in
        requestAnimationFrame(() => {
            setTimeout(() => {
                toast.classList.remove('translate-y-full', 'opacity-0');
            }, 10);
        });
        
        // Remove after 4 seconds
        setTimeout(() => {
            toast.classList.add('translate-y-full', 'opacity-0');
            setTimeout(() => toast.remove(), 500);
        }, 4000);
    }

    const form = document.getElementById('reservation-form');
    
    // Clear error on input
    const inputs = form.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            this.classList.remove('border-red-500');
            const errSpan = document.getElementById('err-' + this.name);
            if (errSpan) {
                errSpan.classList.add('hidden');
                errSpan.innerText = '';
            }
        });
    });

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Reset all errors just in case
        document.querySelectorAll('.error-text').forEach(el => {
            el.classList.add('hidden');
            el.innerText = '';
        });
        inputs.forEach(el => {
            el.classList.remove('border-red-500');
        });

        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerText;
        submitBtn.innerHTML = '<i class="ri-loader-4-line animate-spin inline-block mr-2"></i>Gönderiliyor...';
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
    </script>`;

// Find the old script block and replace it
const startIdx = html.indexOf('<script>');
const endIdx = html.indexOf('</script>', startIdx) + 9; // 9 is length of </script>

if(startIdx !== -1 && endIdx !== -1) {
    const oldScript = html.substring(startIdx, endIdx);
    html = html.replace(oldScript, newScript);
    fs.writeFileSync(path, html, 'utf8');
    console.log('Script updated successfully');
} else {
    console.log('Could not find script block');
}
