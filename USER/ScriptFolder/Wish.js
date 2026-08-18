/*WISH OVERLAYYY PANG OPEN TO NG OVERLAYY*/
const wishBtn = document.getElementById('wishBtn');
const wishOverlay = document.getElementById('wishOverlay');
const closeWish = document.getElementById('closeWish');

if (wishBtn && wishOverlay) {
  wishBtn.addEventListener('click', e => {
    e.preventDefault();          
    wishOverlay.classList.add('active'); // show overlay
  });
}


/*CLOSE BUTTON SA OVERLAY NG WISH*/
if (closeWish) {
  closeWish.addEventListener('click', () => {
    wishOverlay.classList.remove('active'); // hide overlay
  });
}

/* wish BUTTON ACTIVE STATE
   - nagiging pink lang ang "HEART"
   kapag bukas ang overlay */
wishBtn.addEventListener('click', e => {
  e.preventDefault();
  wishOverlay.classList.add('active');

  wishBtn.classList.add('new-active'); // pink state
});

closeWish.addEventListener('click', () => {
  wishOverlay.classList.remove('active');

  wishBtn.classList.remove('new-active'); // tanggal pink
});


/*CLOSE OVERLAY + REMOVE PINK
   kapag click sa labas*/
wishOverlay.addEventListener('click', e => {
  if (e.target === wishOverlay) {
    wishOverlay.classList.remove('active');
    wishBtn.classList.remove('new-active');
  }
});


