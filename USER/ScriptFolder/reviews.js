document.addEventListener("DOMContentLoaded", function () {

  const track = document.querySelector(".reviews-track");
  const cards = document.querySelectorAll(".review-card");
  const nextBtn = document.getElementById("nextBtn");
  const prevBtn = document.getElementById("prevBtn");

  let currentIndex = 0;
  const gap = 30; // same as CSS gap

  function updateCarousel() {
    const cardWidth = cards[0].offsetWidth + gap;
    track.style.transform = `translateX(-${cardWidth * currentIndex}px)`;

    cards.forEach(card => card.classList.remove("active"));
    cards[currentIndex].classList.add("active");
  }

  nextBtn.addEventListener("click", function () {
    if (currentIndex < cards.length - 1) {
      currentIndex++;
    } else {
      currentIndex = 0; // loop to first
    }
    updateCarousel();
  });

  prevBtn.addEventListener("click", function () {
    if (currentIndex > 0) {
      currentIndex--;
    } else {
      currentIndex = cards.length - 1; // loop to last
    }
    updateCarousel();
  });

  window.addEventListener("resize", updateCarousel);

});