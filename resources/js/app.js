// SecureAuth Client Scripts

document.addEventListener('DOMContentLoaded', () => {
    // Toggle Password Visibility
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const targetId = btn.getAttribute('data-toggle-password');
            const input = document.getElementById(targetId);
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            const eyeOpen = btn.querySelector('.eye-open');
            const eyeClosed = btn.querySelector('.eye-closed');

            if (eyeOpen && eyeClosed) {
                if (isPassword) {
                    eyeOpen.classList.add('hidden');
                    eyeClosed.classList.remove('hidden');
                    btn.setAttribute('aria-label', 'Sembunyikan kata sandi');
                } else {
                    eyeOpen.classList.remove('hidden');
                    eyeClosed.classList.add('hidden');
                    btn.setAttribute('aria-label', 'Tampilkan kata sandi');
                }
            }
        });
    });
});
