const wishBtn = document.getElementById('wishBtn');
const wishOverlay = document.getElementById('wishOverlay');
const closeWish = document.getElementById('closeWish');

if (wishBtn && wishOverlay) {
  wishBtn.addEventListener('click', function (e) {
    e.preventDefault();
    wishOverlay.classList.add('active');
    wishBtn.classList.add('new-active');
  });
}

if (closeWish && wishOverlay && wishBtn) {
  closeWish.addEventListener('click', function () {
    wishOverlay.classList.remove('active');
    wishBtn.classList.remove('new-active');
  });
}

if (wishOverlay && wishBtn) {
  wishOverlay.addEventListener('click', function (e) {
    if (e.target === wishOverlay) {
      wishOverlay.classList.remove('active');
      wishBtn.classList.remove('new-active');
    }
  });
}

const bagBtn = document.getElementById('bagBtn');
const bagOverlay = document.getElementById('bagOverlay');
const bagPanel = document.getElementById('bagPanel');
const closeBag = document.getElementById('closeBag');

if (bagBtn && bagOverlay) {
  bagBtn.addEventListener('click', function (e) {
    e.preventDefault();
    bagOverlay.classList.add('active');
    bagBtn.classList.add('new-active');
  });
}

if (closeBag && bagOverlay && bagBtn) {
  closeBag.addEventListener('click', function () {
    bagOverlay.classList.remove('active');
    bagBtn.classList.remove('new-active');
  });
}

if (bagOverlay && bagBtn) {
  bagOverlay.addEventListener('click', function (e) {
    if (e.target === bagOverlay) {
      bagOverlay.classList.remove('active');
      bagBtn.classList.remove('new-active');
    }
  });
}


/*KAPAG MAG ADD OR BAWAS NG QTY*/
document.querySelectorAll('.bag-product-card').forEach(card => {
  
  const decreaseBtn = card.querySelector('.decrease');
  const increaseBtn = card.querySelector('.increase');
  const quantityDisplay = card.querySelector('.qty');

  let count = parseInt(quantityDisplay.textContent); //Start sa 1

  increaseBtn.addEventListener('click', () => {
    count++;
    quantityDisplay.textContent = count;
  });

  decreaseBtn.addEventListener('click', () => {
    if (count > 1) { // minimum of 1 order, di pwede 0 
      count--;
      quantityDisplay.textContent = count;
    }
  });

});

//REMOVE PRODUCT
document.querySelectorAll('.removeBTN').forEach(button => {
  button.addEventListener('click', function() {

    const productCard = this.closest('.bag-product-card, .wish-product-card');

    if(productCard){
      productCard.remove();
    }

  });
});

//PAG ADD FROM WISHLIST TO BAG
const bagGrid = document.getElementById("bagProductGrid");
let bagCounter = document.querySelectorAll(".bag-check").length; //para sa id number

document.querySelectorAll(".addBTN").forEach(button => {
  button.addEventListener("click", function () {

    const card = this.closest(".wish-product-card");
    const img = card.querySelector("img").src;
    const name = card.querySelector("h3").textContent;
    const desc = card.querySelector("p").textContent;
    const price = card.querySelector(".presyo span").textContent;

    const newItem = document.createElement("div");
    newItem.classList.add("bag-product-card");

    bagCounter++;

    bagGrid.insertAdjacentHTML("beforeend", `

      <input type="checkbox" id="bag${bagCounter}" class="bag-check">
      <label for="bag${bagCounter}" class="bag-product-card">

        <div class="product-image">
          <img src="${img}">
        </div>

        <h3>${name}</h3>
        <p>${desc}</p>

        <div class="presyo">
          <span>${price}</span>
        </div>

        <div class="bag-item">
          <div class="bag-row">

            <div class="remove">
              <button class="removeBTN">Remove</button>
            </div>

            <div class="bag-qty">
              <button class="decrease">-</button>
              <span class="qty">1</span>
              <button class="increase">+</button>
            </div>

          </div>
        </div>
      </label>
    `);
    
    card.remove();

  });

});

//para gumana yung remove, increase, decrease sa mga inadd na product from wish panel
bagGrid.addEventListener("click", function(e) {
  const target = e.target;

  // Remove
  if (target.classList.contains("removeBTN")) {
    const card = target.closest(".bag-product-card");
    if (card) card.remove();

    const removeMessage = document.getElementById("bagRemoveMessage");
    removeMessage.classList.add("show");
    setTimeout(() => removeMessage.classList.remove("show"), 2000);
  }

  // Increase
  if (target.classList.contains("increase")) {
    const qtySpan = target.closest(".bag-qty").querySelector(".qty");
    qtySpan.textContent = parseInt(qtySpan.textContent) + 1;
  }

  // Decrease
  if (target.classList.contains("decrease")) {
    const qtySpan = target.closest(".bag-qty").querySelector(".qty");
    let qty = parseInt(qtySpan.textContent);
    if (qty > 1) qtySpan.textContent = qty - 1;
  }
});


//message lalabas pag nag add ng product sa bag from wish
document.querySelectorAll(".addBTN").forEach(button => {

  button.addEventListener("click", function(){

    const wishMessage = document.getElementById("wishMessage");

    wishMessage.classList.add("show");

    setTimeout(() => {
      wishMessage.classList.remove("show");
    }, 2000);

  });

});







/*
/*SEARCH SCRIPT PARA SA BAG BUTTON OK
const searchBtn = document.getElementById('searchTrigger');
const searchOverlay = document.getElementById('searchOverlay');
const closeSearch = document.getElementById('closeSearch');

if (searchBtn && searchOverlay) {
   searchBtn.addEventListener('click', e => {
    e.preventDefault();                 // prevent link behavior
  searchOverlay.classList.add('active'); // show overlay
    
  });
}


/*CLOSE BUTTON SA OVERLAY NG WISH
if (closeSearch) {
  closeSearch.addEventListener('click', () => {
     searchOverlay.classList.remove('active'); // hide overlay
  });
}


/* CLICK OUTSIDE TO CLOSE OVERLAY
   kapag background ang kinlick 
searchOverlay.addEventListener('click', e => {
  if (e.target === searchOverlay) {
    searchOverlay.classList.remove('active');
    document.body.style.overflow = '';
  }
});


/* SEARCH BUTTON ACTIVE STATE
   - nagiging pink lang ang "SEARCH"
   kapag bukas ang overlay 
searchBtn.addEventListener('click', e => {
  e.preventDefault();
  searchOverlay.classList.add('active');

  searchBtn.classList.add('new-active'); // pink state
});

closeSearch.addEventListener('click', () => {
  searchOverlay.classList.remove('active');

  searchBtn.classList.remove('new-active'); // tanggal pink
});


/*CLOSE OVERLAY + REMOVE PINK
   kapag click sa labas
searchOverlay.addEventListener('click', e => {
  if (e.target === searchOverlay) {
    searchOverlay.classList.remove('active');
    searchBtn.classList.remove('new-active');
  }
});
*/

