const bagBtn = document.getElementById("bagBtn");
const bagOverlay = document.getElementById("bagOverlay");
const bagPanel = document.getElementById("bagPanel");
const closeBag = document.getElementById("closeBag");
const checkoutForm = bagPanel ? bagPanel.closest("form") : null;

// OPEN / CLOSE PANEL
function openBagPanel() {
    if (bagOverlay) bagOverlay.classList.add("open");
    if (bagPanel) bagPanel.classList.add("active");
}

function closeBagPanel() {
    if (bagOverlay) bagOverlay.classList.remove("open");
    if (bagPanel) bagPanel.classList.remove("active");
}

if (bagBtn) {
    bagBtn.addEventListener("click", function (e) {
        e.stopPropagation();

        const isOpen = bagPanel && bagPanel.classList.contains("active");
        if (isOpen) {
            closeBagPanel();
        } else {
            openBagPanel();
        }
    });
}

if (closeBag) {
    closeBag.addEventListener("click", function () {
        closeBagPanel();
    });
}

const msgBtn = document.getElementById("msgBtn");
const msgPanel = document.getElementById("msgPanel");

if (msgBtn) {
    msgBtn.addEventListener("click", function (e) {
        e.stopPropagation();
    });
}

if (msgPanel) {
    msgPanel.addEventListener("click", function (e) {
        e.stopPropagation();
    });
}

// CLICK OUTSIDE = CLOSE
document.addEventListener("click", function (e) {
    if (!bagPanel || !bagBtn) return;

    const clickedInsidePanel = bagPanel.contains(e.target);
    const clickedBagBtn = bagBtn.contains(e.target);
    const clickedMsgBtn = msgBtn && msgBtn.contains(e.target);
    const clickedMsgPanel = msgPanel && msgPanel.contains(e.target);

    if (!clickedInsidePanel && !clickedBagBtn && !clickedMsgBtn && !clickedMsgPanel) {
        closeBagPanel();
    }
});

// CARD SELECT / UNSELECT
function setCardSelection(card, checked) {
    if (!card) return;

    const checkbox = card.querySelector(".bag-check-hidden");
    if (!checkbox) return;

    checkbox.checked = checked;
    card.classList.toggle("selected", checked);
}

window.toggleBagItem = function (card, event) {
    if (!card) return;

    // do not toggle when clicking qty/remove buttons
    if (event) {
        const clickedControl = event.target.closest(".increase, .decrease, .removeBTN");
        if (clickedControl) return;
    }

    const checkbox = card.querySelector(".bag-check-hidden");
    if (!checkbox) return;

    setCardSelection(card, !checkbox.checked);
    updateSummary();
};

// BUTTON ACTIONS
document.addEventListener("click", function (e) {
    const increaseBtn = e.target.closest(".increase");
    const decreaseBtn = e.target.closest(".decrease");
    const removeBtn = e.target.closest(".removeBTN");

    // INCREASE
    if (increaseBtn) {
        e.preventDefault();
        e.stopPropagation();

        const card = increaseBtn.closest(".bag-product-list");
        if (!card) return;

        const qtyDisplay = card.querySelector(".qty");
        let qty = parseInt(qtyDisplay.textContent) || 1;
        qty++;
        qtyDisplay.textContent = qty;

        updateSummary();
        return;
    }

    // DECREASE
    if (decreaseBtn) {
        e.preventDefault();
        e.stopPropagation();

        const card = decreaseBtn.closest(".bag-product-list");
        if (!card) return;

        const qtyDisplay = card.querySelector(".qty");
        let qty = parseInt(qtyDisplay.textContent) || 1;

        if (qty > 1) {
            qty--;
            qtyDisplay.textContent = qty;
        }

        updateSummary();
        return;
    }

    // REMOVE
    if (removeBtn) {
        e.preventDefault();
        e.stopPropagation();

        const card = removeBtn.closest(".bag-product-list");
        if (!card) return;

        card.remove();
        updateSummary();
        return;
    }
});

// SUMMARY
function updateSummary() {
    const cards = document.querySelectorAll(".bag-product-list");
    let totalItems = 0;
    let totalPrice = 0;

    cards.forEach(card => {
        const checkbox = card.querySelector(".bag-check-hidden");
        if (!checkbox || !checkbox.checked) return;

        const qty = parseInt(card.querySelector(".qty")?.textContent) || 0;
        const priceText = card.querySelector(".product-price span")?.textContent || "₱0";
        const price = parseFloat(priceText.replace("₱", "").replace(/,/g, "")) || 0;

        totalItems += qty;
        totalPrice += price * qty;
    });

    const qtyEl = document.querySelector(".total-qty");
    const priceEl = document.querySelector(".total-price");

    if (qtyEl) qtyEl.textContent = `Total Qty: ${totalItems}`;
    if (priceEl) priceEl.textContent = `Total Price: ₱${totalPrice.toFixed(2)}`;
}

// START STATE
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".bag-check-hidden").forEach(cb => {
        cb.checked = false;
    });

    document.querySelectorAll(".bag-product-list").forEach(card => {
        card.classList.remove("selected");
    });

    updateSummary();
});

// CHECKOUT VALIDATION
if (checkoutForm) {
    checkoutForm.addEventListener("submit", function (e) {
        const selected = checkoutForm.querySelectorAll(".bag-check-hidden:checked");

        if (selected.length === 0) {
            e.preventDefault();
            alert("Please select at least one item.");
        }
    });
}