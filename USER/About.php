<?php

require_once "includes/connection.php";
require_once "includes/navbarFunctions.php";
  session_start();

  $isLoggedIn = isset($_SESSION['userID']);

  if (isset($_SESSION['userID'])) {
    $userID = $_SESSION['userID'];
  }
  else {
    $userID = 0;
  }

  $toastMessage = $_SESSION['toast_message'] ?? '';
  unset($_SESSION['toast_message']);

//new prod functions
$newProducts = getNewProducts($conn);

//wishlist functions
$wishlistItems = getWishlist($conn, $userID);


//bag function
$openBag = isset($_GET['bag']) && $_GET['bag'] === 'open';

$totalQty = 0;
$totalPrice = 0;
$cartItems = false;

if (isset($_SESSION['userID'])) {
    $cartItems = getBagItems($conn, $userID); 
}

// add to cart function
if (isset($_POST['cartAction']) && isset($_POST['cart_itemID']) && isset($_SESSION['userID'])) {
    $userID = (int) $_SESSION['userID'];
    bagFunction($conn, $userID, $_POST['cartAction'], (int)$_POST['cart_itemID']);
}
else if ($userID == 0 && isset($_SESSION['guest_cart']) && isset($_POST['guestCartAction']) && isset($_POST['variantID'])) {
    bagFunction($conn, 0, $_POST['guestCartAction'], 0, (int)$_POST['variantID']);
}

//subscribe function
if (isset($_POST["subscribe"])) {
    subscribeFunction($conn, $userID, $_POST["email"]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us</title>

  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,500&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <link rel="stylesheet" href="CssFolder/navbar.css">
  <link rel="stylesheet" href="CssFolder/about.css">
  <link rel="stylesheet" href="CssFolder/footer.css">
  <link rel="stylesheet" href="CssFolder/newproduct.css">
  <link rel="stylesheet" href="CssFolder/search.css">
  <link rel="stylesheet" href="CssFolder/BAGPANEL.css">
  <link rel="stylesheet" href="CssFolder/Wish.css">
</head>

<!--MESSAGE KAY ADMIN FROM USR SIDE-->
<?php
  require_once "includes/nav-footer.php";
  showChatbot();
?>

<?php
  require_once "includes/nav-footer.php";
  showLogin();
?>

  <script>
    const isLoggedIn = <?php echo $isLoggedIn ? 'true' : 'false'; ?>;
  </script>

<body>

<nav class="main-navbar">

  <div class="nav-logo">
    <img src="images/2 HomePage/logo2.png" alt="Soft Glam Logo">
  </div>

  <div class="nav-left">
    <a href="HomePage.php">HOME</a>
    <a href="ShopAll.php">SHOP ALL</a>
    <a href="#" id="newBtn" class="nav-link">NEW</a>
    <a href="" class="active">ABOUT</a>
    <a href="Blog.php">BLOG</a>
  </div>

   <div class="nav-right">
    <div class="nav-icons">
      <div class="search-wrapper">
        <input type="text" placeholder="Search for products..." id="searchInput" autocomplete="off">
        <span id="searchTrigger" class="nav-link-search">
          <i class="fa-solid fa-magnifying-glass"></i>
        </span>

        <div id="searchResults" class="search-results"></div>
      </div>

      
      <span id="wishBtn" class="nav-link-wish"><i class="fa-regular fa-heart"></i></span>
      <span id="bagBtn" class="nav-link-bag"><i class="fa-solid fa-bag-shopping"></i></span>
      <a href="UserProfile.php" onclick="goToProfileOrShowLogin(event)">
        <span id="profileBtn" class="nav-link-user">
          <i class="fa-regular fa-user"></i>
        </span>
      </a>
    </div>
  </div>

</nav>

<main>

<section class="about-hero">
  <video autoplay muted loop playsinline>
    <source src="images/1 BG Videos/video1.mp4" type="video/mp4">
  </video>

  <div class="hero-text">
    <p class="eyebrow">Who We Are</p>
    <h1>About Soft Glam</h1>
    <p>Born from a love of beauty, built for every woman who deserves to glow.</p>
  </div>
</section>

<section class="brand-story reveal">
  <div class="section-wrap">
    <div class="story-grid">

      <div class="story-img reveal">
        <img src="images/Blog/Blog.jpg" alt="Soft Glam brand showcase">
      </div>

      <div class="story-content reveal">
        <span class="eyebrow">Our Story</span>
        <h2>Beauty Made for Every Woman</h2>

        <div class="story-points">
          <div class="story-point">
            <i class="fa-solid fa-circle-dot"></i>
            <span>Born from a belief that every woman deserves to feel beautifully herself.</span>
          </div>
          <div class="story-point">
            <i class="fa-solid fa-circle-dot"></i>
            <span>Premium formulas crafted to nourish just as much as they beautify.</span>
          </div>
          <div class="story-point">
            <i class="fa-solid fa-circle-dot"></i>
            <span>A community of women who celebrate their glow — not hide it.</span>
          </div>
          <div class="story-point">
            <i class="fa-solid fa-circle-dot"></i>
            <span>More than a brand. A movement for confident, everyday glam.</span>
          </div>
        </div>

      </div>
    </div>

    <div class="stats-strip reveal">
      <div class="stat-item">
        <div class="stat-num">50+</div>
        <div class="stat-lbl">Products</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">10K+</div>
        <div class="stat-lbl">Happy Customers</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">100%</div>
        <div class="stat-lbl">Cruelty-Free</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">5★</div>
        <div class="stat-lbl">Average Rating</div>
      </div>
    </div>
  </div>
</section>

<section class="values-section reveal">
  <div class="section-wrap">
    <div class="values-head">
      <span class="eyebrow">What We Stand For</span>
      <h2>Our Core Values</h2>
    </div>

    <div class="values-grid">
      <article class="value-card">
        <div class="value-icon"><i class="fa-solid fa-leaf"></i></div>
        <h4>Clean Ingredients</h4>
        <p>No harmful chemicals. No compromise. Just skin-loving formulas you can trust.</p>
      </article>

      <article class="value-card">
        <div class="value-icon"><i class="fa-solid fa-heart"></i></div>
        <h4>Cruelty-Free</h4>
        <p>100% against animal testing — every single product, every single time.</p>
      </article>

      <article class="value-card">
        <div class="value-icon"><i class="fa-solid fa-star"></i></div>
        <h4>Premium Quality</h4>
        <p>Thoughtfully crafted, beautifully packaged. Luxury you can feel from the first use.</p>
      </article>
    </div>
  </div>
</section>


<!--TEAMSMAFHKSDHG,KADJHFGGED-->
<section class="team-wrap">
  <div class="team-header">
    <div class="team-eyebrow">The Team</div>
    <div class="team-title">Meet the faces<br><em>behind the website</em></div>
  </div>

  <div class="team-grid" id="team-grid">

    <div class="member-card" data-delay="0">
      <div class="card-photo">
        <img src="images/sweet.png" alt="Sweet" />
        <div class="card-overlay"></div>
        <div class="role-badge badge-leader">Leader</div>
      </div>
      <div class="card-info">
        <div class="info-top">
          <div class="member-name">Sweet</div>
          <div class="member-initial">S</div>
        </div>
        <div class="member-role">Back-End Developer</div>
        <div class="role-type"><span class="role-dot"></span>Back-End</div>
      </div>
    </div>

    <div class="member-card" data-delay="100">
      <div class="card-photo">
        <img src="images/denise.jpg" alt="Denise" />
        <div class="card-overlay"></div>
        <div class="role-badge badge-member">Member</div>
      </div>
      <div class="card-info">
        <div class="info-top">
          <div class="member-name">Denise</div>
          <div class="member-initial">D</div>
        </div>
        <div class="member-role">Front-End Developer</div>
        <div class="role-type"><span class="role-dot"></span>Front-End</div>
      </div>
    </div>

    <div class="member-card" data-delay="200">
      <div class="card-photo">
        <img src="images/harvey.jpg" alt="Harvey" />
        <div class="card-overlay"></div>
        <div class="role-badge badge-member">Member</div>
      </div>
      <div class="card-info">
        <div class="info-top">
          <div class="member-name">Harvey</div>
          <div class="member-initial">H</div>
        </div>
        <div class="member-role">Back-End Developer</div>
        <div class="role-type"><span class="role-dot"></span>Back-End</div>
      </div>
    </div>

    <div class="member-card" data-delay="300">
      <div class="card-photo">
        <img src="images/viev.jpg" alt="Viev" />
        <div class="card-overlay"></div>
        <div class="role-badge badge-member">Member</div>
      </div>
      <div class="card-info">
        <div class="info-top">
          <div class="member-name">Genniviev</div>
          <div class="member-initial">V</div>
        </div>
        <div class="member-role">Front-End Developer</div>
        <div class="role-type"><span class="role-dot"></span>Front-End</div>
      </div>
    </div>

  </div>
</section>

  

<div class="footer-top-line"></div>

<?php
  require_once "includes/nav-footer.php";
  showFooter($footer);
?>



<!-- NEW PRODUCTS OVERLAYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYYY-->

<div id="newOverlay">
  <div id="newPanel">

    <div class="new-header">
      <h2>NEW</h2>
      <button id="closeNew">&times;</button>
    </div>

    <?php
      require_once "includes/nav-footer.php";
      showNewProduct($newProducts);
    ?>

  </div>
</div>


<!-- ITOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO AY WISHLIST OVERLAY -->
<div id="wishOverlay">
  <div id="wishPanel">

    <div id="wishMessage">Product added to your bag!</div>

    <div class="wish-header">
      <h2>YOUR WISH LIST</h2>
      <button id="closeWish">&times;</button>
    </div>

    <?php
      require_once "includes/nav-footer.php";
      showWishlist($wishlistItems);
    ?>

  </div>
</div>


<!-- ITOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOOO AY BAG OVERLAY -->
 <div id="bagOverlay">
  <div id="bagPanel" class="bag-panel">
    <div class="bag-header">
      <h2>YOUR BAG</h2>
      <span id="closeBag" class="close-btn">&times;</span>
    </div>

    <?php
      require_once "includes/nav-footer.php";
      showBag($cartItems, $totalQty, $totalPrice, $userID, $guestCartItems);;
    ?>

  </div>
</div>

<div class="toast" id="toast">
    <i class="fa-solid fa-circle-exclamation"></i>
    <span id="toast-msg">Done!</span>
</div>

<?php if (!empty($toastMessage)) { ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    //showSection('orders', document.querySelector('.nav-item[data-section="orders"]'));
    showToast('<?php echo addslashes($toastMessage); ?>');
});
</script>
<?php } ?>

<script>
  function goToProduct(productID){
    window.location.href = "ProductInfo.php?id=" + productID;
  }
</script>

<script>
function goToCheckout() {
    window.location.href = "Checkout.php";
}
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    <?php if ($openBag) { ?>
        const bagOverlay = document.getElementById("bagOverlay");
        const bagPanel = document.getElementById("bagPanel");

        if (bagOverlay) bagOverlay.classList.add("open");
        if (bagPanel) bagPanel.classList.add("active");

        syncChatPosition();

        window.history.replaceState({}, document.title, window.location.pathname);
    <?php } ?>
});
</script>

<script>
function toggleBagItem(item, event) {
  if (
    event.target.closest('button') ||
    event.target.closest('form') ||
    event.target.closest('.bag-qty') ||
    event.target.closest('.remove')
  ) {
    return;
  }

  const checkbox = item.querySelector('.bag-check-hidden');
  if (checkbox) {
    checkbox.checked = !checkbox.checked;
    item.classList.toggle('selected', checkbox.checked);
  }
}

function submitCheckoutFromBag() {
  const checkedItems = document.querySelectorAll('.bag-check-hidden:checked');
  const checkoutForm = document.getElementById('checkoutForm');

  checkoutForm.querySelectorAll('input[name="selectedItems[]"]').forEach(input => input.remove());

  if (checkedItems.length === 0) {
    alert('Please select at least one product first.');
    return;
  }

  checkedItems.forEach(item => {
    const hiddenInput = document.createElement('input');
    hiddenInput.type = 'hidden';
    hiddenInput.name = 'selectedItems[]';
    hiddenInput.value = item.value;
    checkoutForm.appendChild(hiddenInput);
  });

  checkoutForm.submit();
}
</script>

<script>
const products = [
  <?php
    $result = mysqli_query($conn, "SELECT productID, productName FROM products");
    while ($row = mysqli_fetch_assoc($result)) {
      echo "{ name: " . json_encode($row['productName']) . ", link: 'ProductInfo.php?id=" . $row['productID'] . "' },";
    }
  ?>
];
</script>

<?php
require_once "includes/navbarFunctions.php";
require_once "includes/nav-footer.php";

$_SESSION['isBlocked'] = isBlocked($conn, $userID);
if ($_SESSION['isBlocked']) {
    showBlocked();
}
?>

<script>
  const isBlocked = <?php echo $_SESSION['isBlocked'] ? 'true' : 'false'; ?>;

  const blockModal = document.getElementById("blockModal");

  console.log("userIsBlocked =", isBlocked);

  if (isBlocked && blockModal) {
    blockModal.classList.add("active");
  }
</script>


<script src="ScriptFolder/navbar.js"></script>
<script src="ScriptFolder/newproducts.js"></script>
<script src="ScriptFolder/about.js"></script>
<script src="ScriptFolder/search.js"></script>
<script src="ScriptFolder/Wish.js"></script>
<script src="ScriptFolder/BagPanel.js"></script>
<script src="ScriptFolder/chatbot.js"></script>

</main>