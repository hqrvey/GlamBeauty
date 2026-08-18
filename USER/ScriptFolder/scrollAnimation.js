// scroll reveal animation for shop cards

const shopCards = document.querySelectorAll('.shop-card');

const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if(entry.isIntersecting){
      entry.target.classList.add('show');
    }
  });
},{
  threshold: 0.2
});

shopCards.forEach(card => {
  observer.observe(card);
});



