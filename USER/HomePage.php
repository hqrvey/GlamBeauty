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

  $category = $_GET['category'] ?? '';

  $toastMessage = $_SESSION['toast_message'] ?? '';
  unset($_SESSION['toast_message']);


$sql = "SELECT 
    p.productID,
    p.productName,
    p.productStatus,
    p.productDesc AS descriptionn,
    pc.categoryName AS category,
    p.price,
    MIN(pi.path) AS filePath,
    MAX(CASE WHEN w.wishID IS NOT NULL THEN 1 ELSE 0 END) AS isWishlisted,
    SUM(oi.quantity) AS total_ordered
FROM ordereditems oi
INNER JOIN productvariant pv ON oi.variantID = pv.variantID
INNER JOIN products p ON pv.productID = p.productID
LEFT JOIN productcategory pc ON p.categoryID = pc.categoryID
LEFT JOIN productimg pi ON pv.variantID = pi.variantID
LEFT JOIN wishlist w 
    ON w.productID = p.productID
    AND w.userID = $userID
WHERE p.productStatus = 'Active'
GROUP BY 
    p.productID,
    p.productName,
    p.productStatus,
    p.productDesc,
    pc.categoryName,
    p.price
ORDER BY total_ordered DESC
LIMIT 8";

$products = $conn->query($sql);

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

//review function
$reviewResult = getReviews($conn, $category);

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
<title>Home Page</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,500&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="CssFolder/navbar.css">
<link rel="stylesheet" href="CssFolder/HomePage.css">
<link rel="stylesheet" href="CssFolder/reviews.css">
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
    <img src="images/2 HomePage/logo2.png" alt="SG Logo">
  </div>

  <div class="nav-left">
    <a href="" class="active">HOME</a>
    <a href="ShopAll.php">SHOP ALL</a>
    <a href="#" id="newBtn" class="nav-link">NEW</a>
    <a href="About.php">ABOUT</a>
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


<div class="container">

  <!-- HERO -->
  <section class="hero">

    <video autoplay muted loop playsinline>
      <source src="images/1 BG Videos/video1.mp4" type="video/mp4">
    </video>

    <div class="hero-content">
      <h1>GLOW WITH CONFIDENCE</h1>
      <p>Discover premium makeup essentials that enhance your natural beauty and elevate your everyday glam.</p>

      <div class="buttons">
        <button class="btn-primary">Shop Now</button>
        <button class="btn-outline">Explore Collection</button>
      </div>
    </div>

  </section>
<section class="promo-marquee">
  <div class="marquee-track">
    <span>100% Cruelty-Free Formulas</span>
    <span>5K+ Satisfied Customers</span>
    <span>Top Rated Beauty Essentials</span>
    <span>Fast Nationwide Shipping</span>

   
    <span>100% Cruelty-Free Formulas</span>
    <span>5K+ Satisfied Customers</span>
    <span>Top Rated Beauty Essentials</span>
    <span>Fast Nationwide Shipping</span>
  </div>
</section>

</div>



<section class="page-container">

  <div class="section-header">
    <span>SHOP BY CATEGORY</span>
  </div>

  <div class="scroll-wrapper" id="scrollWrapper">
    <div class="categories-grid">

      <a href="LipsCategory.php?category=Lips" class="category-card">
        <img src="images/5.1 Lips Category/LipsModels/lips2.jpg" class="card-img" alt="Lips">
        <div class="category-label">Lips</div>
      </a>

      <a href="BrowsCategory.php?category=Brows" class="category-card">
        <img src="images/5.5 Brows Category/brows4.jpg" class="card-img" alt="Brows">
        <div class="category-label">Brows</div>
      </a>

      <a href="CheeksCategory.php?category=Cheeks" class="category-card">
        <img src="images/5.2 Cheeks Category/cheeks2.jpg" class="card-img" alt="Cheeks">
        <div class="category-label">Cheeks</div>
      </a>

      <a href="EyesCategory.php?category=Eyes" class="category-card">
        <img src="images/5.4 Eyes Category/eyes1.jpg" class="card-img" alt="Eyes">
        <div class="category-label">Eyes</div>
      </a>

      <a href="FaceCategory.php?category=Face" class="category-card">
        <img src="images/5.3 Face Category/face1.jpg" class="card-img" alt="Face">
        <div class="category-label">Face</div>
      </a>

    </div>
  </div>

</section>


<section class="featured">
  <h2>
    Discover the top pick, our most-loved makeup product in the entire shop
  </h2>

  <div class="shop-grid">
    <?php
      require_once "includes/nav-footer.php";
      showProducts($conn, $products);
    ?>
  </div>
</section>

<div class="section-head">
  <h2>Beauty Reviews</h2>
  <p>
    Every glow tells a story. Explore honest reviews from women who have
    transformed their daily beauty routine with our carefully crafted
    formulas made to nourish, enhance, and empower.
  </p>
</div>

<div class="reviews-outer">
  <div class="reviews-track" id="track">

    <?php
      require_once "includes/nav-footer.php";
      showReviews($reviewResult);
    ?>

  </div>
</div>


<div class="controls">
  <button class="ctrl-btn" id="prevBtn">
    <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
  </button>
  <button class="ctrl-btn" id="nextBtn">
    <svg viewBox="0 0 24 24"><polyline points="9 6 15 12 9 18"/></svg>
  </button>
</div>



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


<script src="ScriptFolder/HomePage.js"></script>
<script src="ScriptFolder/reviews.js"></script>
<script src="ScriptFolder/navbar.js"></script>
<script src="ScriptFolder/scrollAnimation.js"></script>
<script src="ScriptFolder/newproducts.js"></script>
<script src="ScriptFolder/search.js"></script>
<script src="ScriptFolder/LoginSignup.js"></script>
<script src="ScriptFolder/Wish.js"></script>
<script src="ScriptFolder/BagPanel.js"></script>
<script src="ScriptFolder/chatbot.js"></script>

</body>
</html>