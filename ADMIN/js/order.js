// Function na tatawagin kapag pinindot yung menu button
function toggleSidebar(){

  // Hinahanap ang element na may id="sidebar"
  // then i-toggle (add/remove) ang class na "active"
  // kapag may "active" → lalabas ang sidebar
  document.getElementById("sidebar").classList.toggle("active");

  // Hinahanap ang main content wrapper
  // then i-toggle ang class na "shift"
  // para gumalaw pakanan ang content
  document.getElementById("mainWrapper").classList.toggle("shift");
}

// Function para mag-filter ng orders
// status = value (all, pending, delivered, cancelled)
// btn = yung button na pinindot
function filterOrders(status, btn){

  // Kinukuha lahat ng filter buttons
  let buttons = document.querySelectorAll(".filter-buttons button");

  // Tinatanggal ang "active" class sa lahat ng buttons
  // para walang naka-highlight
  buttons.forEach(b => b.classList.remove("active"));

  // Nilalagyan ng "active" class yung pinindot na button
  // para ma-highlight siya
  btn.classList.add("active");

  // Kinukuha lahat ng rows sa table
  let rows = document.querySelectorAll("#orderTable tr");

  // Iche-check bawat row isa-isa
  rows.forEach(row => {

    // Kapag "all" ang pinili
    // ipapakita lahat ng rows
    if(status === "all"){
      row.style.display = "";
    } 

    // Kapag yung data-status ng row ay same sa selected status
    // ipapakita yung row
    else if(row.getAttribute("data-status") === status){
      row.style.display = "";
    } 

    // Kapag hindi match ang status
    // itatago ang row
    else{
      row.style.display = "none";
    }

  });
}

/// UPDATED JS NG PENDING SA DASHBOARDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDDD
const status = new URLSearchParams(window.location.search).get("status");

if (status === "pending") {
    document.getElementById("pendingBtn").click();
}

////////// NEW MODAL PARA SA DECLINE AND ACCEPT
var selectedOrderId = '';

var productImages = {
 // MGA IMAGE HERE
};

var placeholderImages = {
 
};

/*function openModal(orderId, customer, product, total, status, productType) {
  selectedOrderId = orderId;

  document.getElementById('orderNumber').textContent = 'Order #GB-' + orderId;
  document.getElementById('productName').textContent = product;
  document.getElementById('customerName').textContent = customer;
  document.getElementById('orderTotal').textContent = total;
  document.getElementById('orderStatus').textContent = status;

  var imageWrapper = document.getElementById('prod-img-wrap');
  var imageUrl = "uploads/glambeauty.png";
  var fallbackUrl = "uploads/glambeauty.png";

  var image = document.createElement('img');
  image.className = 'product-img';
  image.src = imageUrl;
  image.alt = product;
  image.onerror = function() {
    if (fallbackUrl) {
      image.src = fallbackUrl;
      image.onerror = function() {
        imageWrapper.innerHTML = '<div class="product-img-placeholder" style="background:#fce4ef;"><img src="" alt="No image" style="width:80px;height:80px;object-fit:contain;opacity:0.4;"/></div>';
      };
    } else {
      imageWrapper.innerHTML = '<div class="product-img-placeholder" style="background:#fce4ef;"><img src="" alt="No image" style="width:80px;height:80px;object-fit:contain;opacity:0.4;"/></div>';
    }
  };

  imageWrapper.innerHTML = '';
  imageWrapper.appendChild(image);

  document.getElementById('overlay').classList.add('open');
}*/

function closeModal() {
  document.getElementById('overlay').classList.remove('open');
}

function handleAction(action) {
  fetch("processOrder.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            action: action,
            orderID: selectedOrderId
        })
    })
    .then(res => res.json())
    .then(data => {
        console.log("Server response:", data);

        // Close modal once
        closeModal();

        // Show toast once
        var message = action === 'accept'
            ? 'Order #' + selectedOrderId + ' accepted!'
            : 'Order #' + selectedOrderId + ' declined.';

        var toast = document.getElementById('toast');
        toast.textContent = message;
        toast.classList.add('show');
        setTimeout(() => toast.classList.remove('show'), 2500);

        // Refresh the page after a short delay
        setTimeout(() => {
            window.location.reload();
        }, 500); // wait until toast disappears
    })
    .catch(err => console.error("Error:", err));
}

document.getElementById('overlay').addEventListener('click', function(event) {
  if (event.target === this) closeModal();
});