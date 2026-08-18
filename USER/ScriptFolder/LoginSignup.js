document.addEventListener('DOMContentLoaded', () => {
    requestAnimationFrame(() => document.body.classList.add('loaded'));
    initPasswordToggles();
    initLoginForm();
    initSignupForm();
    generateCaptcha();
});

function initPasswordToggles() {
    document.querySelectorAll('.password-wrap').forEach(wrap => {
        const input  = wrap.querySelector('input');
        const button = wrap.querySelector('.toggle-pw');
        if (!input || !button) return;

        button.addEventListener('click', () => {
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            button.textContent = isHidden ? 'Hide' : 'Show';
        });
    });
}

function validateEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

let currentCaptcha = "";

function generateCaptcha() {
    const canvas = document.getElementById("captchaCanvasSignup");
    if (!canvas) return;

    const ctx = canvas.getContext("2d");
    const chars = "ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789";
    let captchaText = "";

    canvas.width = 150;
    canvas.height = 40;

    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.fillStyle = "#f2f0ee";
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    for (let i = 0; i < 150; i++) {
        ctx.fillStyle = `rgba(0, 0, 0, ${Math.random() * 0.3})`;
        ctx.beginPath();
        ctx.arc(
            Math.random() * canvas.width,
            Math.random() * canvas.height,
            Math.random() * 1.5,
            0,
            Math.PI * 2
        );
        ctx.fill();
    }

    for (let i = 0; i < 12; i++) {
        ctx.strokeStyle = `rgba(0, 0, 0, ${Math.random() * 0.5})`;
        ctx.lineWidth = Math.random() * 2;
        ctx.beginPath();
        ctx.moveTo(Math.random() * canvas.width, Math.random() * canvas.height);
        ctx.lineTo(Math.random() * canvas.width, Math.random() * canvas.height);
        ctx.stroke();
    }

    ctx.font = "bold 24px Arial";
    ctx.textBaseline = "middle";
    ctx.textAlign = "center";

    for (let i = 0; i < 6; i++) {
        const char = chars.charAt(Math.floor(Math.random() * chars.length));
        captchaText += char;

        const xOffset = 18 + (i * 23);
        const yOffset = canvas.height / 2 + (Math.random() * 8 - 4);
        const angle = (Math.random() - 0.5) * 0.5;

        ctx.save();
        ctx.translate(xOffset, yOffset);
        ctx.rotate(angle);
        ctx.fillStyle = `rgb(${Math.floor(Math.random() * 100)}, ${Math.floor(Math.random() * 100)}, ${Math.floor(Math.random() * 100)})`;
        ctx.fillText(char, 0, 0);
        ctx.restore();
    }

    currentCaptcha = captchaText;
    console.log("Generated captcha:", currentCaptcha);

    const formData = new FormData();
    formData.append("captcha", currentCaptcha);

    fetch("includes/save.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => console.log("PHP response:", data))
    .catch(err => console.log("Fetch error:", err));
}

document.addEventListener("DOMContentLoaded", function () {
    generateCaptcha();
});

/*function initSignupForm() {
    const form = document.getElementById('signupFormEl');
    if (!form) return;

    form.addEventListener('submit', function (e) {
        const fname    = document.getElementById('Fname').value.trim();
        const lname    = document.getElementById('Lname').value.trim();
        const bday     = document.getElementById('bday').value;
        const sex      = document.getElementById('sex').value;
        const phone    = document.getElementById('phone').value.trim();
        const email    = document.getElementById('emailCreate').value.trim();
        const password = document.getElementById('passwordCreate').value.trim();
        const confirm  = document.getElementById('Confirmpassword').value.trim();
        const terms    = document.getElementById('termsCheck').checked;
        const captchaInput = document.getElementById('captchaInputSignup').value.trim();

        if (!fname || !lname || !bday || !sex || !phone || !email || !password || !confirm || !captchaInput) {
            e.preventDefault();
            alert('Please fill in all required fields.');
            return;
        }

        if (!validateEmail(email)) {
            e.preventDefault();
            alert('Please enter a valid email address.');
            return;
        }

        if (password.length < 8) {
            e.preventDefault();
            alert('Password must be at least 8 characters.');
            return;
        }

        if (password !== confirm) {
            e.preventDefault();
            alert('Passwords do not match.');
            return;
        }

        if (!terms) {
            e.preventDefault();
            alert('Please accept the Terms & Conditions to continue.');
            return;
        }

        if (captchaInput !== currentCaptcha) {
            e.preventDefault();
            alert('Captcha does not match.');
            generateCaptcha();
            document.getElementById('captchaInputSignup').value = "";
            return;
        }
    });
}*/

const termsContent = document.getElementById("termsContent");
const termsFooter = document.getElementById("termsFooter");
const modal = document.getElementById("terms-modal");

function openModal(id) {
    document.getElementById(id).style.display = "flex";
    document.body.classList.add("no-scroll");
}

function closeModal(id) {
    document.getElementById(id).style.display = "none";
    document.body.classList.remove("no-scroll");
}

window.onclick = function(event) {
    if (event.target === modal) {
        closeModal('terms-modal');
    }
}

if (termsContent) {
    termsContent.addEventListener("scroll", function () {
        if (termsContent.scrollTop + termsContent.clientHeight >= termsContent.scrollHeight - 5) {
            termsFooter.style.display = "block";
        }
    });
}


function openOTP() {
    document.getElementById("otpModal").style.display = "flex";
}

function closeOTP() {
    document.getElementById("otpModal").style.display = "none";
}

const inputs = document.querySelectorAll(".otp-input");
inputs.forEach((input, index) => {
    input.addEventListener("input", () => {
        if (input.value.length === 1 && index < inputs.length - 1) {
            inputs[index + 1].focus();
        }
    });

    input.addEventListener("keydown", (e) => {
        if (e.key === "Backspace" && !input.value && index > 0) {
            inputs[index - 1].focus();
        }
    });
});
