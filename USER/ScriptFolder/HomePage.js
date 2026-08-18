// kunin lahat ng category cards
const cards = document.querySelectorAll('.category-card');

// lagyan ng hover effect bawat card
cards.forEach(card => {
  card.addEventListener('mouseenter', () => {
    cards.forEach(c => c.classList.remove('expanded'));
    card.classList.add('expanded');
  });

  card.addEventListener('mouseleave', () => {
    card.classList.remove('expanded');
  });
});

// drag to scroll function
const wrapper = document.getElementById('scrollWrapper');

let isDown = false;
let startX;
let scrollLeft;

if (wrapper) {
  wrapper.addEventListener('mousedown', e => {
    isDown = true;
    wrapper.classList.add('dragging');
    startX = e.pageX - wrapper.offsetLeft;
    scrollLeft = wrapper.scrollLeft;
  });

  wrapper.addEventListener('mouseleave', () => {
    isDown = false;
    wrapper.classList.remove('dragging');
  });

  wrapper.addEventListener('mouseup', () => {
    isDown = false;
    wrapper.classList.remove('dragging');
  });

  wrapper.addEventListener('mousemove', e => {
    if (!isDown) return;

    e.preventDefault();

    const x = e.pageX - wrapper.offsetLeft;
    const walk = (x - startX) * 1.5;
    wrapper.scrollLeft = scrollLeft - walk;
  });
}