document.addEventListener("DOMContentLoaded", function () {

  const newBtn = document.getElementById('newBtn');
  const newOverlay = document.getElementById('newOverlay');
  const closeNew = document.getElementById('closeNew');
  const navLinks = document.querySelectorAll('.nav-left a');

  if (!newBtn || !newOverlay || !closeNew) return;

  let previousActive = null; // 🔥 save previous active link

  function openOverlay(e) {
    e.preventDefault();

    // Save current active link
    previousActive = document.querySelector('.nav-left a.active');

    // Remove all active
    navLinks.forEach(link => link.classList.remove('active'));

    // Make NEW active
    newBtn.classList.add('active');

    // Show overlay
    newOverlay.classList.add('active');
  }

  function closeOverlay() {
    newOverlay.classList.remove('active');
    newBtn.classList.remove('active');
    document.body.style.overflow = '';

    // Restore previous active
    if (previousActive) {
      previousActive.classList.add('active');
    }
  }

  newBtn.addEventListener('click', openOverlay);
  closeNew.addEventListener('click', closeOverlay);

  newOverlay.addEventListener('click', function(e){
    if(e.target === newOverlay){
      closeOverlay();
    }
  });

});