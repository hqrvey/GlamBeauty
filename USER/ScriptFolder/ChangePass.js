function sendCode() {
    const email = document.getElementById('pass-email').value.trim();
    if (!email) { showToast('Please enter your email'); return; }

    showToast('Verification code sent to ' + email);

    document.getElementById('step-email').style.display = 'none';
    document.getElementById('step-code').style.display = 'flex';

    // OTP 
    const otpInputs = document.querySelectorAll('.otp-input');
    otpInputs.forEach((input, i) => {
        input.addEventListener('input', () => {
            if (input.value && i < otpInputs.length - 1) {
                otpInputs[i + 1].focus();
            }
        });
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !input.value && i > 0) {
                otpInputs[i - 1].focus();
            }
        });
    });
}

function verifyCode() {
    const otpInputs = document.querySelectorAll('.otp-input');
    const code = Array.from(otpInputs).map(i => i.value).join('');
    if (code.length < 6) { showToast('Please enter the complete 6-digit code'); return; }

    showToast('Code verified!');
    document.getElementById('step-code').style.display = 'none';
    document.getElementById('step-newpass').style.display = 'flex';
}

function resendCode() {
    showToast('A new code has been sent to your email.');
}

function togglePass(id, icon) {
    const input = document.getElementById(id);
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

function saveNewPassword() {
    const newPass = document.getElementById('new-pass').value;
    const confirmPass = document.getElementById('confirm-pass').value;

    if (!newPass || !confirmPass) { showToast('Please fill in both fields'); return; }
    if (newPass !== confirmPass) { showToast('Passwords do not match'); return; }
    if (newPass.length < 8) { showToast('Password must be at least 8 characters'); return; }

    showToast('Password changed successfully!');

    setTimeout(() => {
        document.getElementById('step-newpass').style.display = 'none';
        document.getElementById('step-email').style.display = 'flex';
        document.getElementById('pass-email').value = '';
        document.getElementById('new-pass').value = '';
        document.getElementById('confirm-pass').value = '';
        document.querySelectorAll('.otp-input').forEach(i => i.value = '');
    }, 2000);
}