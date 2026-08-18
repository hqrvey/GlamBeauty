<?php

$isLoggedIn = isset($_SESSION['userID']);

if (isset($_SESSION['userID'])) {
  $userID = $_SESSION['userID'];
}
else {
  $userID = 0;
}

function showProducts($conn, $products) {
  while($row = mysqli_fetch_assoc($products)) { ?>
    <!-- CARD 1 -->
    <div class="shop-card" onclick="goToProduct(<?php echo $row['productID']; ?>)">
      <div class="shop-img">
        <i class="<?php echo $row['isWishlisted'] ? 'fa-solid' : 'fa-regular'; ?> fa-heart heart"
          data-productid="<?php echo $row['productID']; ?>"
          style="color: <?php echo $row['isWishlisted'] ? '#e4879e' : '#bbb'; ?>;"
          onclick="event.stopPropagation(); toggleHeart(event, this)"></i>
        <img src="<?php echo $row["filePath"] ?>">
      </div>

      <div class="shop-info">
        <h4><?php echo $row["productName"] ?></h4>

        <?php
          $variantColors = [];
          $variantQuery = mysqli_query($conn, "SELECT hexColor FROM productvariant WHERE productID = " . (int)$row['productID']);

          while ($variant = mysqli_fetch_assoc($variantQuery)) {
              $variantColors[] = $variant;
          }
        ?>

        <div class="colors">
          <?php foreach ($variantColors as $variant) { ?>
            <span class="color-dot" style="background: <?php echo htmlspecialchars($variant['hexColor']); ?>;"></span>
          <?php } ?>
        </div>

        <div class="shop-bottom">
          <div>
            <span class="price">₱ <?php echo $row["price"] ?></span>
          </div>
          <button><i class="fa-solid fa-bag-shopping"></i></button>
        </div>
      </div>
    </div>
  <?php }
}

function showReviews($reviewResult) {
    if ($reviewResult && mysqli_num_rows($reviewResult) > 0) {
      
      $first = true;
        while ($review = mysqli_fetch_assoc($reviewResult)) { ?>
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
                  Product: <?php echo htmlspecialchars($review['productName']); ?>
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
        <p class="quote">"No reviews yet."</p>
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
    <?php }
}


$footerResult = $conn->query("SELECT * FROM storeinfo LIMIT 1");
$footer = mysqli_fetch_assoc($footerResult);
function showFooter($footer) {
  ?>
  <footer class="footer-main">

  <div class="brand-col">
    <div class="brand-name"><?php echo $footer['storeName']; ?></div>
    <div class="brand-tagline">Curated for you.</div>

    <div class="social-icons">
      <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
      <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
      <a href="#"><i class="fa-brands fa-instagram"></i></a>
    </div>

    <div class="follow-label">Follow Us</div>
  </div>


  <div class="nav-col">
    <nav class="nav-links">
      <a href="#" >About</a>
      <a href="#">Blog</a>
      <a href="#">Services</a>
      <a href="#">FAQ</a>
      <a href="#">Support</a>
    </nav>

    <div class="subscribe-section">
      <div class="subscribe-label">Stay Updated :</div>
      <form action="" method="post" id="subscribeForm">
        <div class="subscribe-form">
            <input type="email" name="email" placeholder="Enter your registered email address">
            <button type="submit" name="subscribe">Subscribe</button>
        </div>
      </form>
    </div>
  </div>


  <div class="contact-col">
    <div class="contact-block">
      <div class="contact-item">
        <div class="label">Call :</div>
        <div class="value"><?php echo $footer['phoneNo']; ?></div>
      </div>
      <div class="contact-item">
        <div class="label">Email :</div>
        <div class="value"><?php echo $footer['email']; ?></div>
      </div>
    </div>
  </div>

</footer>

<div class="footer-bottom">
  <p>© 2025 Glam Beauty — All Rights Reserved | Developed by Powder Spot Girls ft. Mojo-jojo.</p>
</div>
<?php 
}

function showNewProduct($newProducts) {
?>
  <div class="new-product-grid">
    <?php while ($row = mysqli_fetch_assoc($newProducts)) { 
      $desc = $row['productDesc'];

      if (strlen($desc) > 50) {
        $desc = substr($desc, 0, 50) . '...';
      }
    ?>
      <div class="new-product-card" onclick="goToProduct(<?php echo $row['productID']; ?>)">
        <div class="product-image-new">
          <img src="<?php echo $row['productImage']; ?>" alt="<?php echo $row['productName']; ?>">
        </div>
        <h3><?php echo $row['productName']; ?></h3>
        <p><?php echo htmlspecialchars($desc); ?></p>
      </div>
    <?php } ?>
  </div>
<?php
}

function showWishlist($wishlistItems) {
  ?>
      <?php if (!isset($_SESSION['userID'])) { ?>
      <div class="wish-login-panel">
      <div class="wish-login">
        <div class="login-header">
          <h2 class="login-title">Welcome</h2>
          <p class="login-subtitle">Please login or signup first.</p>
        </div>
    
        <a href="Login.php"><button class="login-btn">Log in</button></a>
        <a href="Signup.php"><button class="signup-btn">Sign up</button></a>
      </div>
      </div>

  <div class="wish-product-grid">

      <?php } else if ($wishlistItems && mysqli_num_rows($wishlistItems) > 0) { ?>
        
        <?php while ($row = mysqli_fetch_assoc($wishlistItems)) { 
          $desc = $row['productDesc'];

          if (strlen($desc) > 50) {
            $desc = substr($desc, 0, 50) . '...';
          }
          ?>
          <div class="wish-product-card">
            <div class="product-image-wish">
              <img src="<?php echo $row['path']; ?>" alt="<?php echo $row['productName']; ?>">
            </div>

            <h3><?php echo $row['productName']; ?></h3>
            <p><?php echo htmlspecialchars($desc); ?></p>

            <div class="presyo">
              <span>₱<?php echo number_format($row['price'], 2); ?></span>
            </div>

            <div class="wish-buttons">
              <form method="post" style="display:inline;">
                  <input type="hidden" name="productID" value="<?php echo $row['productID']; ?>">
                  <button type="submit" name="removeWish" class="remove-btn">Remove</button>
              </form>

              <button class="add-btn" onclick="goToProduct(<?php echo $row['productID']; ?>)">
                Add to Bag
              </button>
            </div>
          </div>
        <?php } ?>

      <?php } 
      else { ?>
        <p>Your wishlist is empty.</p>
      <?php } ?>
    </div>
  <?php
}


$guestCartItems = [];
if ($userID == 0 && !empty($_SESSION['guest_cart'])) {
    $variantIDs = array_keys($_SESSION['guest_cart']);
    $variantIDs = array_map('intval', $variantIDs);

    if (!empty($variantIDs)) {
        $idList = implode(',', $variantIDs);

        $guestSql = "SELECT
                        pv.variantID,
                        pv.color,
                        p.productID,
                        p.productName,
                        p.productDesc,
                        p.price,
                        MIN(pi.path) AS path
                     FROM productvariant pv
                     INNER JOIN products p ON pv.productID = p.productID
                     LEFT JOIN productimg pi ON pv.variantID = pi.variantID
                     WHERE pv.variantID IN ($idList)
                     GROUP BY pv.variantID
                     ORDER BY pv.variantID DESC";

        $guestResult = mysqli_query($conn, $guestSql);

        while ($row = mysqli_fetch_assoc($guestResult)) {
            $variantID = (int)$row['variantID'];
            $row['quantity'] = $_SESSION['guest_cart'][$variantID]['quantity'];
            $guestCartItems[] = $row;
        }
    }
}

function showBag($cartItems, $totalQty, $totalPrice, $userID, $guestCartItems = []) {
?>
  <div class="product-list">
    <?php if ($userID == 0 && !empty($guestCartItems)) { ?>
      
      <?php foreach ($guestCartItems as $row) {
          $subtotal = $row['price'] * $row['quantity'];
          $totalQty += $row['quantity'];
          $totalPrice += $subtotal;
      ?>
        <div class="bag-product-list" onclick="toggleBagItem(this, event)">

          <input 
            type="checkbox" 
            name="selectedItems[]" 
            value="<?php echo $row['variantID']; ?>"
            class="bag-check-hidden"
          >

          <div class="product-image">
            <img src="<?php echo $row['path']; ?>">
          </div>

          <div class="product-details">
            <h3><?php echo $row['productName']; ?></h3>
            <p><?php echo $row['color']; ?></p>

            <div class="product-price">
              <span>₱<?php echo number_format($row['price'], 2); ?></span>
            </div>

            <div class="bag-item">
              <div class="bag-row">

                <div class="remove" onclick="event.stopPropagation();">
                  <form method="post" action="" style="display:inline;">
                    <input type="hidden" name="variantID" value="<?php echo $row['variantID']; ?>">
                    <button type="submit" name="guestCartAction" value="remove" class="removeBTN">Remove</button>
                  </form>
                </div>

                <div class="bag-qty" onclick="event.stopPropagation();">
                  <form method="post" action="" style="display:inline;">
                    <input type="hidden" name="variantID" value="<?php echo $row['variantID']; ?>">
                    <button type="submit" name="guestCartAction" value="decrease" class="decrease">-</button>
                  </form>

                  <span class="qty"><?php echo $row['quantity']; ?></span>

                  <form method="post" action="" style="display:inline;">
                    <input type="hidden" name="variantID" value="<?php echo $row['variantID']; ?>">
                    <button type="submit" name="guestCartAction" value="increase" class="increase">+</button>
                  </form>
                </div>

              </div>
            </div>
          </div>
        </div>
      <?php } ?>

    <?php } else if ($cartItems && mysqli_num_rows($cartItems) > 0) { ?>
      
      <?php while($row = mysqli_fetch_assoc($cartItems)) {
          $subtotal = $row['price'] * $row['quantity'];
          $totalQty += $row['quantity'];
          $totalPrice += $subtotal;
      ?>
        <div class="bag-product-list" onclick="toggleBagItem(this, event)">

          <input 
            type="checkbox" 
            name="selectedItems[]" 
            value="<?php echo $row['cart_itemID']; ?>"
            class="bag-check-hidden"
          >

          <div class="product-image">
            <img src="<?php echo $row['path']; ?>">
          </div>

          <div class="product-details">
            <h3><?php echo $row['productName']; ?></h3>
            <p><?php echo $row['color']; ?></p>

            <div class="product-price">
              <span>₱<?php echo number_format($row['price'], 2); ?></span>
            </div>

            <div class="bag-item">
              <div class="bag-row">

                <div class="remove" onclick="event.stopPropagation();">
                  <form method="post" action="" style="display:inline;">
                    <input type="hidden" name="cart_itemID" value="<?php echo $row['cart_itemID']; ?>">
                    <button type="submit" name="cartAction" value="remove" class="removeBTN">Remove</button>
                  </form>
                </div>

                <div class="bag-qty" onclick="event.stopPropagation();">
                  <form method="post" action="" style="display:inline;">
                    <input type="hidden" name="cart_itemID" value="<?php echo $row['cart_itemID']; ?>">
                    <button type="submit" name="cartAction" value="decrease" class="decrease">-</button>
                  </form>

                  <span class="qty"><?php echo $row['quantity']; ?></span>

                  <form method="post" action="" style="display:inline;">
                    <input type="hidden" name="cart_itemID" value="<?php echo $row['cart_itemID']; ?>">
                    <button type="submit" name="cartAction" value="increase" class="increase">+</button>
                  </form>
                </div>

              </div>
            </div>
          </div>
        </div>
      <?php } ?>

    <?php } else { ?>
      <div class="bag-product-list">
        <div class="product-details">
          <h3>Your bag is empty</h3>
          <p>Add products to see them here.</p>
        </div>
      </div>
    <?php } ?>
  </div>

  <div class="bag-summary">
    <h3>Order Summary</h3>

    <div class="total-summary">
      <p class="total-qty">Total Qty: <?php echo $totalQty; ?></p>
      <p class="total-price">Total Price: ₱<?php echo number_format($totalPrice, 2); ?></p>
    </div>

    <form method="post" action="<?php echo ($userID == 0) ? 'GuestCheckout.php' : 'Checkout.php'; ?>" id="checkoutForm">
      <button id="checkout-btn" type="button" onclick="submitCheckoutFromBag()">CHECKOUT</button>
    </form>
  </div>
<?php
}

function showChatbot() {
?>
  <div id="msgBtn" onclick="toggleMsgPanel()">
    <i class="fa-regular fa-comment-dots"></i>
    <span id="msgBadge"></span>
  </div>

  <div id="msgPanel">
    <div class="msgHeader">
      Admin Beauty
      <span class="closeBtn" onclick="toggleMsgPanel()">&times;</span>
    </div>

    <div class="msgBody" id="chatBox"></div>

    <div class="quick-replies">
      <button class="qr-chip" onclick="insertQR(this)">Who is Glam Beauty?</button>
      <button class="qr-chip" onclick="insertQR(this)">Available payment methods.</button>
    </div>

    <div class="msgInputArea">
      <input type="text" id="msgInput" name="msgInput" placeholder="Type a message..." required>
      <button id="sendBtn" onclick="sendMessage()">Send</button>
    </div>
  </div>
<?php
}

function showLogin() {
  ?>
    <div class="block-overlay" id="loginModal">
    <div class="login-box">
      <button class="close-login" id="closeLoginModal">✕</button>
  
      <div class="login-header">
        <div class="login-avatar">
          <i class="fa-regular fa-user"></i>
        </div>
        <h2 class="login-title">Welcome</h2>
        <p class="login-subtitle">Login or create an account</p>
      </div>
  
      <a href="Login.php"><button class="login-btn">Log in</button></a>
      <a href="Signup.php"><button class="signup-btn">Sign up</button></a>

    </div>
  </div>
  <?php
}


if (isset($_POST['continueGuest'])) {
    session_unset();

    header("Location: HomePage.php");
    exit();
}
function showBlocked() {
  ?>
    <div class="login-overlay" id="blockModal">
    <div class="login-box">
  
      <div class="login-header">
        <div class="block-avatar">
          <i class="fa-solid fa-ban"></i>
        </div>
        <h2 class="block-title">Blocked</h2>
        <p class="login-subtitle">Your account has been blocked by the admin.</p>
      </div>
  
      <a href="Login.php"><button class="login-btn">Log in</button></a>
      <a href="Signup.php"><button class="signup-btn">Sign up</button></a>

     <form action="" method="post">
      <div class="guest">
          <a href="HomePage.php"><button type="submit" name="continueGuest" class="guest-btn" style="background:none; border:none; cursor:pointer;">
              Continue as Guest
          </button></a>
      </div>
      </form>

    </div>
  </div>
  <?php
}