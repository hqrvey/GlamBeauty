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

  unset($_SESSION['isBuyNow']);
  unset($_SESSION['buy_now_item']);
  unset($_SESSION['checkout_selected_items']);

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Product not found.");
}

if (isset($_POST['addToBag']) || isset($_POST['buyNow'])) {

    $productID = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $redirectUrl = "ProductInfo.php?id=" . $productID;
    $isBuyNow = isset($_POST['buyNow']);
    $userID = isset($_SESSION['userID']) ? (int) $_SESSION['userID'] : 0;

    $variantID = isset($_POST['variantID']) ? (int) $_POST['variantID'] : 0;
    $quantity = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 0;

    if ($productID <= 0 || $variantID <= 0 || $quantity <= 0) {
        $_SESSION['toast_message'] = "Invalid product data.";
        header("Location: " . $redirectUrl);
        exit;
    }

    $stockSql = "SELECT stock_quantity FROM productvariant WHERE variantID = $variantID";
    $stockResult = mysqli_query($conn, $stockSql);

    if (!$stockResult || mysqli_num_rows($stockResult) == 0) {
        $_SESSION['toast_message'] = "Variant not found.";
        header("Location: " . $redirectUrl);
        exit;
    }

    $stockRow = mysqli_fetch_assoc($stockResult);
    $stockQty = (int) $stockRow['stock_quantity'];

    if ($quantity > $stockQty) {
        $_SESSION['toast_message'] = "Not enough stock available.";
        header("Location: " . $redirectUrl);
        exit;
    }

    if ($isBuyNow) {
        $_SESSION['isBuyNow'] = true;
        $_SESSION['buy_now_item'] = [
            'productID' => $productID,
            'variantID' => $variantID,
            'quantity' => $quantity
        ];

        unset($_SESSION['checkout_selected_items']);

        header("Location: " . ($userID == 0 ? "GuestCheckout.php" : "Checkout.php"));
        exit;
    }

    if ($userID == 0) {
        if (!isset($_SESSION['guest_cart'])) {
            $_SESSION['guest_cart'] = [];
        }

        $currentQty = $_SESSION['guest_cart'][$variantID]['quantity'] ?? 0;
        $newQty = $currentQty + $quantity;

        if ($newQty > $stockQty) {
            $_SESSION['toast_message'] = "Preferred quantity exceeded the stock.";
            header("Location: " . $redirectUrl);
            exit;
        }

        $_SESSION['guest_cart'][$variantID] = [
            'variantID' => $variantID,
            'quantity' => $newQty
        ];

        $_SESSION['toast_message'] = "Product added to bag successfully.";
        header("Location: " . $redirectUrl);
        exit;
    }

    $checkSql = "SELECT cart_itemID, quantity
                 FROM cart
                 WHERE userID = $userID AND variantID = $variantID";
    $checkResult = mysqli_query($conn, $checkSql);

    if ($checkResult && mysqli_num_rows($checkResult) > 0) {
        $cartRow = mysqli_fetch_assoc($checkResult);
        $cartItemID = (int) $cartRow['cart_itemID'];
        $currentQty = (int) $cartRow['quantity'];
        $newQty = $currentQty + $quantity;

        if ($newQty > $stockQty) {
            $_SESSION['toast_message'] = "Preferred quantity exceeded the stock.";
            header("Location: " . $redirectUrl);
            exit;
        }

        $updateSql = "UPDATE cart SET quantity = $newQty WHERE cart_itemID = $cartItemID";
        $updateResult = mysqli_query($conn, $updateSql);

        if (!$updateResult) {
            $_SESSION['toast_message'] = "Failed to update bag.";
            header("Location: " . $redirectUrl);
            exit;
        }
    } else {
        $insertSql = "INSERT INTO cart (userID, variantID, quantity)
                      VALUES ($userID, $variantID, $quantity)";
        $insertResult = mysqli_query($conn, $insertSql);

        if (!$insertResult) {
            $_SESSION['toast_message'] = "Failed to add product to bag.";
            header("Location: " . $redirectUrl);
            exit;
        }
    }

    $_SESSION['toast_message'] = "Product added to bag successfully.";
    header("Location: " . $redirectUrl);
    exit;
}

$productID = $_GET['id'];

$isWishlisted = false;

if (isset($_SESSION['userID'])) {
    $userID = (int) $_SESSION['userID'];
    $productID = (int) $_GET['id'];

    $wishCheck = mysqli_query($conn, "SELECT wishID FROM wishlist WHERE userID = $userID AND productID = $productID LIMIT 1");
    $isWishlisted = mysqli_num_rows($wishCheck) > 0;
}

$sql = "SELECT 
    p.productID,
    p.productName,
    p.productDesc,
    p.price,
    pc.categoryName
    FROM products p
    LEFT JOIN productcategory pc ON p.categoryID = pc.categoryID
    WHERE p.productID = $productID
    LIMIT 1";

$result = $conn->query($sql);
$product = mysqli_fetch_assoc($result);

$variantSql = "SELECT 
    pv.variantID,
    pv.color,
    pv.hexColor,
    pi.path
    FROM productvariant pv
    LEFT JOIN productimg pi ON pv.variantID = pi.variantID
    WHERE pv.productID = $productID
    ORDER BY pv.variantID ASC";

$variantResult = $conn->query($variantSql);
//$var = mysqli_fetch_assoc($variantResult);

$variants = [];
while ($row = mysqli_fetch_assoc($variantResult)) {
    $variants[] = $row;
}

$categoryName = $product['categoryName'];
$products = $conn->query("
    SELECT 
        p.productID,
        p.productName,
        p.price,
        MIN(pi.path) AS filePath
    FROM products p
    LEFT JOIN productcategory pc ON p.categoryID = pc.categoryID
    LEFT JOIN productvariant pv ON p.productID = pv.productID
    LEFT JOIN productimg pi ON pv.variantID = pi.variantID
    WHERE pc.categoryName = '$categoryName'
      AND p.productID != $productID
      AND p.productStatus = 'Active'
    GROUP BY p.productID, p.productName, p.price
    ORDER BY RAND()
    LIMIT 3
");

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


$reviewSql = "SELECT
    r.reviewID,
    r.rating,
    r.feedback,
    a.firstName,
    a.lastName,
    a.profile_photo,
    pv.color
FROM review r
INNER JOIN ordereditems oi ON r.order_itemID = oi.order_itemID
INNER JOIN productvariant pv ON oi.variantID = pv.variantID
INNER JOIN products p ON pv.productID = p.productID
LEFT JOIN account a ON r.userID = a.userID
WHERE p.productID = $productID
ORDER BY r.rating DESC
LIMIT 10";

$reviewResult = $conn->query($reviewSql);
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $product['productName']; ?></title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,500&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="CssFolder/productinfo.css">
<link rel="stylesheet" href="CssFolder/navbar.css">
<link rel="stylesheet" href="CssFolder/newproduct.css">
<link rel="stylesheet" href="CssFolder/reviews.css">
<link rel="stylesheet" href="CssFolder/footer.css">
<link rel="stylesheet" href="CssFolder/about.css">
<link rel="stylesheet" href="CssFolder/search.css">
<link rel="stylesheet" href="CssFolder/BAGPANEL.css">
<link rel="stylesheet" href="CssFolder/Wish.css">
<link rel="stylesheet" href="CssFolder/UserProfile.css">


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
<div class="product">

  <!-- LEFT -->
  <div class="image-area">

    <div class="thumb-column">
      <?php foreach ($variants as $index => $variant) { ?>
        <img 
          src="<?php echo $variant['path']; ?>" 
          class="thumb <?php echo $index === 0 ? 'active' : ''; ?>"
          onclick="selectThumb(this, '<?php echo $variant['path']; ?>')">
      <?php } ?>
    </div>

    <div class="main-image">
      <img id="mainImg" 
     src="<?php echo !empty($variants) ? $variants[0]['path'] : ''; ?>" 
     alt="">
    </div>

  </div>

  <!-- RIGHT -->
  <div class="info-side">

    <div class="category">CATEGORY · <?php echo $product['categoryName']; ?></div>

    <!-- TITLE WITH HEART -->
    <div class="title-row">
      <div class="title"><?php echo $product['productName']; ?></div>
      <i class="<?php echo $isWishlisted ? 'fa-solid' : 'fa-regular'; ?> fa-heart heart"
        id="wishlistHeart"
        data-productid="<?php echo $product['productID']; ?>"
        style="color: <?php echo $isWishlisted ? '#e4879e' : '#bbb'; ?>;"
        onclick="toggleHeart(event, this)"></i>
    </div>

    <div class="price">₱ <?php echo $product['price']; ?></div>

    <p class="description">
      <?php echo $product['productDesc']; ?>
    </p>

    <div class="shade-label">Shade</div>
    <div class="shade-options">
      <?php foreach ($variants as $index => $variant) { ?>
        <div 
          class="swatch <?php echo $index === 0 ? 'active' : ''; ?>"
          style="background: <?php echo $variant['hexColor']; ?>;"
          onclick="selectShade(this, '<?php echo $variant['path']; ?>', '<?php echo $variant['variantID']; ?>')">
        </div>
      <?php } ?>
    </div>

    <!-- STICKY CTA -->
    <div class="cta-wrapper">
      <form method="post">
      <div class="cta">
        <div class="qty-control">
            <button type="button" onclick="changeQty(-1)">−</button>
            <span id="qty">1</span>
            <button type="button" onclick="changeQty(1)">+</button>
          </div>

          <input type="hidden" name="quantity" id="quantityInput" value="1">
          <input type="hidden" name="variantID" id="variantID" value="<?php echo !empty($variants) ? $variants[0]['variantID'] : ''; ?>">

          <button type="submit" name="addToBag" class="add-btn">Add to Bag</button>
          <button type="submit" name="buyNow" class="buy-btn">Buy Now</button>
      </div>
      </form>
    </div>

    <!-- ACCORDION -->
    <!--<div class="details">

      <div class="detail-item" onclick="toggleDetail(this)">
        <div class="detail-header">
          <span>What It Is</span>
          <span>+</span>
        </div>
        <div class="detail-content">
          A soft matte lipstick available in flattering shades perfect for everyday glam.
        </div>
      </div>

      <div class="detail-item" onclick="toggleDetail(this)">
        <div class="detail-header">
          <span>Ingredients</span>
          <span>+</span>
        </div>
        <div class="detail-content">
          Enriched with Meadowfoam Seed Oil and Vitamin C.
        </div>
      </div>

      <div class="detail-item" onclick="toggleDetail(this)">
        <div class="detail-header">
          <span>How To Use</span>
          <span>+</span>
        </div>
        <div class="detail-content">
          Apply directly to lips starting from the center outward.
        </div>
      </div>

    </div>-->

  </div>
</div>
</div>


<section class="recommend-section">
  <div class="recommend-container">

    <div class="recommend-head">
      <h2>You Might Also Like</h2>
    </div>

    <div class="recommend-grid">
      <?php if ($products && mysqli_num_rows($products) > 0) { ?>
        <?php while ($related = mysqli_fetch_assoc($products)) { ?>
          <div class="recommend-card" onclick="goToProduct(<?php echo $related['productID']; ?>)">
            <img src="<?php echo htmlspecialchars($related['filePath']); ?>" alt="<?php echo htmlspecialchars($related['productName']); ?>">
            <h3><?php echo htmlspecialchars($related['productName']); ?></h3>
            <span class="recommend-price">₱<?php echo number_format($related['price'], 2); ?></span>
            <button 
              type="button" 
              class="recommend-btn"
              onclick="event.stopPropagation(); goToProduct(<?php echo $related['productID']; ?>)">
              Shop Now
            </button>
          </div>
        <?php } ?>
      <?php } else { ?>
        <p>No related products available.</p>
      <?php } ?>
    </div>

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

    <?php if ($reviewResult && mysqli_num_rows($reviewResult) > 0) { ?>
      
      <?php $first = true; ?>
      <?php while ($review = mysqli_fetch_assoc($reviewResult)) { ?>
        <div class="review-card <?php echo $first ? 'active' : ''; ?>">
          <p class="quote">
            "<?php echo htmlspecialchars($review['feedback']); ?>"
          </p>

          <div class="author">
            <div class="author-left">
              <div class="avatar">
                <?php if (!empty($review['profile_photo'])) { ?>
                  <img src="<?php echo htmlspecialchars($review['profile_photo']); ?>" alt="Reviewer">
                <?php } else { ?>
                  <img src="images/default-profile.png" alt="Reviewer">
                <?php } ?>
              </div>

              <div class="author-info">
                <div class="name">
                  <?php echo htmlspecialchars($review['firstName'] . ' ' . $review['lastName']); ?>
                </div>
                <div class="role">
                  Shade: <?php echo htmlspecialchars($review['color']); ?>
                </div>
              </div>
            </div>

            <div class="stars">
              <?php
                for ($i = 1; $i <= 5; $i++) {
                  echo $i <= (int)$review['rating'] ? '★' : '☆';
                }
              ?>
            </div>
          </div>
        </div>
        <?php $first = false; ?>
      <?php } ?>

    <?php } else { ?>
      <div class="review-card active">
        <p class="quote">"No reviews yet for this product."</p>
        <div class="author">
          <div class="author-left">
            <div class="author-info">
              <div class="name">Be the first to review</div>
              <div class="role">Customer feedback will appear here</div>
            </div>
          </div>
          <div class="stars">☆☆☆☆☆</div>
        </div>
      </div>
    <?php } ?>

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

        const url = new URL(window.location.href);
        url.searchParams.delete("bag");
        window.history.replaceState({}, document.title, url.pathname + url.search);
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

<script src="ScriptFolder/productInfo.js"></script>
<script src="ScriptFolder/navbar.js"></script>
<script src="ScriptFolder/newproducts.js"></script>
<script src="ScriptFolder/reviews.js"></script>
<script src="ScriptFolder/about.js"></script>
<script src="ScriptFolder/search.js"></script>
<script src="ScriptFolder/Wish.js"></script>
<script src="ScriptFolder/BagPanel.js"></script>
<script src="ScriptFolder/LoginSignup.js"></script>
<script src="ScriptFolder/chatbot.js"></script>

</body>
</html>