const forgotForm = document.getElementById('forgotForm');
const verificationForm = document.getElementById('VerificationInput');
const changePasswordForm = document.getElementById('change-password-inputs');

const emailInput = document.getElementById('email');

const sendCodeBtn = document.querySelector('.auth-form-create .main-btn');
const changePassBtn = document.getElementById('verifyCodeBtn-forgotPass');
const savePasswordBtn = document.getElementById('savePasswordBtn-forgotPass');

const codeInputs = document.querySelectorAll('.code-input');
const passwordInputs = document.querySelectorAll('#change-password-inputs input[type="password"]');

// SEND CODE PAGE VALIDATION
/*if (sendCodeBtn && emailInput) {
    sendCodeBtn.addEventListener('click', function (event) {
        const emailValue = emailInput.value.trim();

        if (emailValue === "") {
            event.preventDefault();
            alert("Please enter your email.");
            return;
        }

        if (!emailValue.includes("@")) {
            event.preventDefault();
            alert("Please enter a valid email address.");
            return;
        }
    });
}*/

// VERIFY OTP PAGE VALIDATION
/*if (changePassBtn && codeInputs.length > 0) {
    changePassBtn.addEventListener('click', function (event) {
        let code = "";

        codeInputs.forEach(input => {
            code += input.value.trim();
        });

        if (code.length !== 6) {
            event.preventDefault();
            alert("Verification code must contain 6 digits.");
            return;
        }
    });
}*/

// CHANGE PASSWORD PAGE VALIDATION
/*if (savePasswordBtn && passwordInputs.length >= 2) {
    savePasswordBtn.addEventListener('click', function (event) {
        const newPassword = passwordInputs[0].value.trim();
        const confirmPassword = passwordInputs[1].value.trim();

        if (newPassword === "" || confirmPassword === "") {
            event.preventDefault();
            alert("Please fill in all password fields.");
            return;
        }

        if (newPassword !== confirmPassword) {
            event.preventDefault();
            alert("New password and confirm password do not match.");
            return;
        }
    });
}*/

// AUTO MOVE OTP INPUTS
if (codeInputs.length > 0) {
    codeInputs.forEach((input, index) => {
        input.addEventListener('input', () => {
            if (input.value.length === input.maxLength) {
                const nextInput = codeInputs[index + 1];
                if (nextInput) nextInput.focus();
            }
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && input.value === "") {
                const prevInput = codeInputs[index - 1];
                if (prevInput) prevInput.focus();
            }
        });
    });
}

// SHOW / HIDE PASSWORD
const toggles = document.querySelectorAll(".togglePassword");

if (toggles.length > 0) {
    toggles.forEach(toggle => {
        toggle.addEventListener("click", () => {
            const input = toggle.previousElementSibling;

            if (!input) return;

            if (input.type === "password") {
                input.type = "text";
                toggle.textContent = "Hide";
            } else {
                input.type = "password";
                toggle.textContent = "Show";
            }
        });
    });
}