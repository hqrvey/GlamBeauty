document.addEventListener("DOMContentLoaded", function () {

  const mainImg = document.getElementById("mainImg");
  const thumbs = document.querySelectorAll(".thumb");

  let currentIndex = 0;
  let autoSlide;

  const images = Array.from(thumbs).map(t => t.src);

  if (images.length > 0) {
    mainImg.src = images[0];
    thumbs[0].classList.add("active");
  }

  function updateImage(index) {
    currentIndex = index;
    mainImg.style.opacity = 0;

    setTimeout(() => {
      mainImg.src = images[currentIndex];
      mainImg.style.opacity = 1;
    }, 200);

    thumbs.forEach((thumb, i) => {
      thumb.classList.toggle("active", i === currentIndex);
    });
  }

  thumbs.forEach((thumb, index) => {
    thumb.addEventListener("click", () => {
      updateImage(index);
      resetAutoSlide();
    });
  });

  function startAutoSlide() {
    autoSlide = setInterval(() => {
      currentIndex++;
      if (currentIndex >= images.length) {
        currentIndex = 0;
      }
      updateImage(currentIndex);
    }, 4000);
  }

  function resetAutoSlide() {
    clearInterval(autoSlide);
    startAutoSlide();
  }

  startAutoSlide();
});

window.selectShade = function (el, imgPath, variantID) {
  document.querySelectorAll('.swatch').forEach(s => s.classList.remove('active'));
  el.classList.add('active');

  document.getElementById('mainImg').src = imgPath;
  document.getElementById('variantID').value = variantID;

  document.querySelectorAll('.thumb').forEach(t => {
    t.classList.remove('active');
    if (t.getAttribute('src') === imgPath) {
      t.classList.add('active');
    }
  });
};

window.toggleDetail = function (el) {
  document.querySelectorAll(".detail-item").forEach(item => {
    if (item !== el) {
      item.classList.remove("active");
    }
  });

  el.classList.toggle("active");
};

window.toggleHeart = function (event, el) {
  event.stopPropagation();

  const productID = el.getAttribute("data-productid");
  console.log("Product ID:", productID);

  const xhr = new XMLHttpRequest();
  xhr.open("POST", "includes/wishlist.php", true);
  xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

  xhr.onreadystatechange = function () {
    if (xhr.readyState === 4 && xhr.status === 200) {
      const response = xhr.responseText.trim();

      if (response === "added") {
        el.classList.remove("fa-regular");
        el.classList.add("fa-solid");
        el.style.color = "#e4879e";
        window.location.href = "ProductInfo.php?id=" + productID;
      } 
      else if (response === "removed") {
        el.classList.remove("fa-solid");
        el.classList.add("fa-regular");
        el.style.color = "#bbb";
        window.location.href = "ProductInfo.php?id=" + productID;
      } 
      else if (response === "login") {
        const loginModal = document.getElementById("loginModal");
        if (loginModal) {
          loginModal.classList.add("active");
        }
      } 
      else {
        alert("Something went wrong.");
      }
    }
  };

  xhr.send("productID=" + encodeURIComponent(productID));
};

window.changeQty = function (delta) {
  const qtyEl = document.getElementById("qty");
  const qtyInput = document.getElementById("quantityInput");

  let value = parseInt(qtyInput.value) || 1;
  value += delta;

  if (value < 1) value = 1;
  if (value > 20) value = 20;

  qtyEl.textContent = value;
  qtyInput.value = value;
};