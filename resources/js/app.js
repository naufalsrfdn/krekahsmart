// resources/js/app.js

// Import Bootstrap JavaScript
import * as bootstrap from 'bootstrap';

// Import Alpine.js
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

// === Fungsi Global untuk Toggle Password Visibility ===
window.setupPasswordToggle = function(toggleBtnId, passwordInputId) {
    const toggleBtn = document.getElementById(toggleBtnId);
    const passwordInput = document.getElementById(passwordInputId);

    const eyeClosedSVG = '<svg style="width: 20px; height: 20px; color: #6c757d;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>';
    const eyeOpenSVG = '<svg style="width: 20px; height: 20px; color: #6c757d;" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M13.875 18.25a.75.75 0 01-1.06 0l-5.625-5.625a.75.75 0 010-1.06l5.625-5.625a.75.75 0 111.06 1.06L9.56 12l4.315 4.315a.75.75 0 010 1.06z" /></svg>';

    if (toggleBtn && passwordInput) {
        toggleBtn.innerHTML = passwordInput.getAttribute('type') === 'password' ? eyeClosedSVG : eyeOpenSVG;

        toggleBtn.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.innerHTML = type === 'password' ? eyeClosedSVG : eyeOpenSVG;
        });
    }
};
// === Akhir Fungsi Global ===

// Tidak perlu lagi memanggil setupPasswordToggle di sini (DOMC) untuk setiap halaman
// Karena akan dipanggil langsung dari Blade di shown.bs.modal atau onload