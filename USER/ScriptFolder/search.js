/* ito naman sa pag slide ng searh bar */
const searchTrigger = document.getElementById("searchTrigger");
const navIcons = document.querySelector(".nav-icons");

const searchInput = document.getElementById("searchInput");
const searchResults = document.getElementById("searchResults");

searchTrigger.addEventListener("click", () => {
  if (navIcons.classList.contains("search-active")) {
    searchResults.style.display = "none";
    navIcons.classList.remove("search-active");
  }
  else {
    navIcons.classList.toggle("search-active");
  }
});


/*sa pag scroll down, babalik yung magnifying glass sa initial place nya
wari pinindot sya ng user, tas naisipan nya bigla na mag scroll, di nya na 
need pindutin ulit yung magnifying glass para bumalik sa initial place */
window.addEventListener("scroll", () => {
  if (navIcons.classList.contains("search-active")) {
    navIcons.classList.remove("search-active");
    searchResults.style.display = "none";
  }
});

searchInput.addEventListener("input", function () {
  const query = this.value.trim().toLowerCase();
  searchResults.innerHTML = "";

  if (query === "") {
    searchResults.style.display = "none";
    return;
  }

  const matches = products.filter(product =>
    product.name.toLowerCase().includes(query)
  );

  if (matches.length > 0) {
    matches.forEach(product => {
      const item = document.createElement("a");
      item.href = product.link;
      item.classList.add("search-result-item");
      item.textContent = product.name;
      searchResults.appendChild(item);
    });

    searchResults.style.display = "block";
  } else {
    searchResults.innerHTML = `<div class="search-no-result">No products found</div>`;
    searchResults.style.display = "block";
  }
});