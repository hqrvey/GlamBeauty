
  // Kinukuha ang lahat ng slides at navigation buttons
  const slides = document.querySelectorAll('.carousel .slide');
  const carouselNext = document.querySelector('.carousel-btn.next');
  const carouselPrev = document.querySelector('.carousel-btn.prev');

  if (slides.length > 0 && carouselNext && carouselPrev) {

    let current = 0; // Current slide index

    // Function para ipakita ang tamang slide
    function showSlide(index) {
      slides.forEach(slide => slide.classList.remove('active'));
      slides[index].classList.add('active');
    }

    // Next button functionality
    carouselNext.addEventListener('click', () => {
      current = (current + 1) % slides.length; // Loop forward
      showSlide(current);
    });

    // Previous button functionality
    carouselPrev.addEventListener('click', () => {
      current = (current - 1 + slides.length) % slides.length; // Loop backward
      showSlide(current);
    });

    // Auto slide every 4 seconds
    setInterval(() => {
      current = (current + 1) % slides.length;
      showSlide(current);
    }, 4000);
  }
