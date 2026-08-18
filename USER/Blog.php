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
  <title>Blog</title>

  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,500&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="CssFolder/navbar.css">
  <link rel="stylesheet" href="CssFolder/footer.css">
  <link rel="stylesheet" href="CssFolder/blog.css">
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
    <img src="images/2 HomePage/logo2.png" alt="SG Logo">
  </div>

  <div class="nav-left">
    <a href="HomePage.php">HOME</a>
    <a href="ShopAll.php">SHOP ALL</a>
    <a href="#" id="newBtn" class="nav-link">NEW</a>
    <a href="About.php">ABOUT</a>
    <a href="" class="active">BLOG</a>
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

<div class="hero">
  <h1>
    Turn Heads<br>
    with Flawless Makeup Creations
  </h1>
  <p>
    Boost your beauty brand with scroll-stopping makeup visuals and
    trend-driven content crafted by skilled creators who know how to
    make every look glow.
  </p>
</div>

<div class="carousel-wrapper">
  <div class="carousel-track">

    <div class="card">
      <video autoplay muted loop playsinline>
        <source src="images/1 BG Videos/WST BLOG VIDEOS/blog1.mp4" type="video/mp4">
      </video>
    </div>
    
  
    
    <div class="card">
      <video autoplay muted loop playsinline>
        <source src="images/1 BG Videos/WST BLOG VIDEOS/blog3.mp4" type="video/mp4">
      </video>
    </div>
    
    <div class="card">
      <video autoplay muted loop playsinline>
        <source src="images/1 BG Videos/WST BLOG VIDEOS/blog4.mp4" type="video/mp4">
      </video>
    </div>
    
    <div class="card">
      <video autoplay muted loop playsinline>
        <source src="images/1 BG Videos/WST BLOG VIDEOS/blog5.mp4" type="video/mp4">
      </video>
    </div>
    
    <div class="card">
      <video autoplay muted loop playsinline>
        <source src="images/1 BG Videos/video1.mp4" type="video/mp4">
      </video>
    </div>

        <div class="card">
          <video autoplay muted loop playsinline>
            <source src="images/1 BG Videos/WST BLOG VIDEOS/blog1.mp4" type="video/mp4">
          </video>
        </div>
      
        
        <div class="card">
          <video autoplay muted loop playsinline>
            <source src="images/1 BG Videos/WST BLOG VIDEOS/blog3.mp4" type="video/mp4">
          </video>
        </div>
        
        
        <div class="card">
          <video autoplay muted loop playsinline>
            <source src="images/1 BG Videos/WST BLOG VIDEOS/blog4.mp4" type="video/mp4">
          </video>
        </div>
        
        <div class="card">
          <video autoplay muted loop playsinline>
            <source src="images/1 BG Videos/WST BLOG VIDEOS/blog5.mp4" type="video/mp4">
          </video>
        </div>
        
        <div class="card">
          <video autoplay muted loop playsinline>
            <source src="images/1 BG Videos/video1.mp4" type="video/mp4">
          </video>
        </div>

  </div>
</div>

<div class="pillars reveal">
  <div class="pillar">
    <div class="pillar-num">01</div>
    <h3>Trend-Driven Looks</h3>
    <p>We create makeup concepts inspired by the latest beauty trends, ensuring your brand always feels fresh, relevant, and scroll-stopping.</p>
  </div>

  <div class="pillar">
    <div class="pillar-num">02</div>
    <h3>Flawless Execution</h3>
    <p>From soft glam to bold editorial, every look is crafted with precision, blending technique and artistry for camera-ready perfection.</p>
  </div>

  <div class="pillar">
    <div class="pillar-num">03</div>
    <h3>Brand-Focused Beauty</h3>
    <p>We design makeup visuals that align with your brand identity — enhancing your message while elevating your overall aesthetic.</p>
  </div>
</div>

<div class="section-title reveal">
  <p class="section-label">Featured</p>
  <h2>Beauty Guides Worth <em>Exploring</em></h2>
  <p>Expert tips, trend insights, and makeup inspiration crafted to elevate your beauty game.</p>
</div>

<div class="articles-grid reveal">

  <a href="https://www.allure.com/story/makeup-routine-order" target="_blank" class="article-card-link">
    <div class="article-card">
      <img src="images/2 HomePage/HP1.webp" alt="Soft Glam Makeup Look">
      <div class="article-content">
        <p class="article-tag">Soft Glam</p>
        <h3>The Secret to a Flawless Soft Glam</h3>
        <p>Master the art of radiant skin, seamless blending, and that effortless glow everyone loves.</p>
      </div>
    </div>
  </a>

  <a href="https://www.allure.com/story/pro-tips-for-applying-smoky-under-eye-makeup" target="_blank"
    class="article-card-link">
    <div class="article-card">
      <img src="images/3 HP Right/HPR2.jpg" alt="Bold Eye Makeup Look">
      <div class="article-content">
        <p class="article-tag">Trends</p>
        <h3>Bold Eyes That Steal the Spotlight</h3>
        <p>From graphic liners to smokey shadows, discover eye looks that make a statement.</p>
      </div>
    </div>
  </a>

</div>

<div class="section-title reveal">
  <p class="section-label">Latest</p>
  <h2>Fresh Beauty <em>Insights</em></h2>
  <p>Discover the newest trends, expert techniques, and insider secrets from the world of makeup artistry.</p>
</div>

<section class="latest-section reveal">

  <a href="https://www.allure.com/story/glass-skin-k-beauty" target="_blank" class="post-card-link">
    <div class="post-card">
      <img src="images/4 LandingPage/LP3.jpg" alt="Glowing Skin Makeup">
      <div class="post-content">
        <div class="post-meta">By Sophia Lee · March 2026</div>
        <h4>The Secret to Radiant, Glass-Like Skin</h4>
        <p>Learn the layering techniques and product combinations that create that flawless, lit-from-within glow.</p>
        <span class="read-more">Read Article</span>
      </div>
    </div>
  </a>

  <a href="https://www.sephora.com/beauty/smokey-eye-makeup" target="_blank" class="post-card-link">
    <div class="post-card">
      <img src="images/4 LandingPage/LP4.jpg" alt="Smokey Eye Makeup">
      <div class="post-content">
        <div class="post-meta">By Marcus Chen · February 2026</div>
        <h4>Smokey Eyes Made Effortless</h4>
        <p>Step-by-step blending tips to achieve a bold, sultry eye look without harsh lines or fallout.</p>
        <span class="read-more">Read Article</span>
      </div>
    </div>
  </a>

</section>

<section class="results-section reveal">
  <p class="section-label">Results</p>
  <h2>Real Transformations, <em>Real Glow</em></h2>
  <p>See how our beauty techniques elevate confidence, enhance features, and create stunning makeup transformations.</p>

  <div class="results-images">
    <div class="result-slot">
      <img src="images/2 HomePage/HP1.webp" alt="Makeup Transformation 1">
    </div>
    <div class="result-slot">
      <img src="images/5.1 Lips Category/LipsModels/lips2.jpg" alt="Makeup Transformation 2">
    </div>
    <div class="result-slot">
      <img src="images/5.1 Lips Category/LipsModels/lips5.jpg" alt="Editorial Makeup Look">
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


<script src="ScriptFolder/blog.js"></script>
<script src="ScriptFolder/navbar.js"></script>
<script src="ScriptFolder/newproducts.js"></script>
<script src="ScriptFolder/search.js"></script>
<script src="ScriptFolder/Wish.js"></script>
<script src="ScriptFolder/BagPanel.js"></script>
<script src="ScriptFolder/chatbot.js"></script>


</body>
</html>