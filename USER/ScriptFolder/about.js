document.addEventListener('DOMContentLoaded', function () {
  const cards = document.querySelectorAll('.member-card');

  const observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        const delay = parseInt(entry.target.dataset.delay || '0');
        setTimeout(function () {
          entry.target.classList.add('visible');
        }, delay);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15 });

  cards.forEach(function (card) {
    observer.observe(card);
  });

  // Fallback: reveal all cards if already in viewport on load
  setTimeout(function () {
    cards.forEach(function (card) {
      if (!card.classList.contains('visible')) {
        const delay = parseInt(card.dataset.delay || '0');
        setTimeout(function () {
          card.classList.add('visible');
        }, delay);
      }
    });
  }, 600);
});