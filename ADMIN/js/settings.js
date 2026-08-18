

// ── Password Show/Hide Toggle ──
function togglePass(inputId, icon) {
    const input = document.getElementById(inputId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

// ── Smooth Scroll + Active Nav Highlight on click ──
// Flag to pause the scroll observer briefly after a click
// so the clicked link stays active during the scroll animation.
let isScrollingFromClick = false;
let scrollTimeout = null;

document.querySelectorAll('.settings-nav-link[href^="#"]').forEach(link => {
    link.addEventListener('click', function (e) {
        e.preventDefault();

        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        document.querySelectorAll('.settings-nav-link').forEach(l => l.classList.remove('active'));
        this.classList.add('active');

        // Pause observer-driven highlighting for 800ms
        isScrollingFromClick = true;
        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(() => {
            isScrollingFromClick = false;
        }, 800);
    });
});

// ── Highlight active nav link on scroll ──
const sections = document.querySelectorAll('.settings-section');
const navLinks = document.querySelectorAll('.settings-nav-link[href^="#"]');

const observer = new IntersectionObserver((entries) => {
    if (isScrollingFromClick) return; // Don't override a click-set active link

    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const id = entry.target.getAttribute('id');
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + id) {
                    link.classList.add('active');
                }
            });
        }
    });
}, { rootMargin: '-30% 0px -60% 0px' });


// ── Save button feedback ──
document.querySelectorAll('.btn-primary, .btn-primary-forgot').forEach(btn => {
    btn.addEventListener('click', function () {

        const original = this.textContent;
        this.textContent = '✓ Saved!';
        this.style.background ='#34a853';
        setTimeout(() => {
            this.textContent = original;
            this.style.background = '';
        }, 2000);
    });
});