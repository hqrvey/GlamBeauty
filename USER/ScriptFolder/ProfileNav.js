 const codeInputs = document.querySelectorAll('.otp-input');
 
 // ─── SECTION NAVIGATION ───────────────────────────────────────────────────────
 function showSection(id, navEl) {
  document.querySelectorAll('.content-area').forEach(section => {
    section.classList.remove('visible');
  });

  const target = document.getElementById(id);
  if (target) {
    target.classList.add('visible');
  }

  document.querySelectorAll('.nav-item').forEach(item => {
    item.classList.remove('active');
  });

  if (navEl) {
    navEl.classList.add('active');
  }
}

  function filterOrders(filter, btn) {
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  if (btn) btn.classList.add('active');

  const cards = document.querySelectorAll('#orders-list .order-card');
  cards.forEach(card => {
    if (filter === 'all' || card.dataset.status === filter) {
      card.style.display = 'flex';
    } else {
      card.style.display = 'none';
    }
  });
}

  document.addEventListener('DOMContentLoaded', function () {
  filterOrders('all', document.querySelector('.tab-btn[data-tab="all"]'));
});

  // ─── MODAL HELPERS ────────────────────────────────────────────────────────────

  function openModal(id) {
    const el = document.getElementById(id);
    if (el) el.classList.add('open');
  }

  function closeModal(id) {
    const el = document.getElementById(id);
    if (el) el.classList.remove('open');
  }

  // Close modal when clicking the overlay backdrop
  document.addEventListener('click', function (e) {
    if (e.target.classList.contains('modal-overlay')) {
      e.target.classList.remove('open');
    }
  });


  // ─── CONFIRM REMOVE ───────────────────────────────────────────────────────────

  function confirmRemove(item) {
    if (confirm('Remove ' + item + '? This cannot be undone.')) {
      showToast(item.charAt(0).toUpperCase() + item.slice(1) + ' removed.');
    }
  }

  // ─── PHOTO UPLOAD ─────────────────────────────────────────────────────────────

  function handlePhotoUpload(event) {
    const file = event.target.files[0];
    if (!file) return;
    if (file.size > 1024 * 1024) { showToast('Photo exceeds 1 MB limit'); return; }

    const reader = new FileReader();
    reader.onload = function (e) {
      const src = e.target.result;

      // Update sidebar avatar
      const sa = document.getElementById('sidebar-avatar');
      if (sa) sa.innerHTML = '<img src="' + src + '" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">';

      // Update form photo slot
      const slot = document.getElementById('form-photo-slot');
      if (slot) {
        const icon = document.getElementById('form-photo-icon');
        if (icon) icon.remove();
        let img = slot.querySelector('img.preview');
        if (!img) {
          img = document.createElement('img');
          img.className = 'preview';
          slot.appendChild(img);
        }
        img.src = src;
        img.style.cssText = 'width:100%;height:100%;object-fit:cover;display:block;border-radius:50%;';
      }

      showToast('Photo updated!');
    };
    reader.readAsDataURL(file);
  }

  // ─── CHANGE PASSWORD ──────────────────────────────────────────────────────────

  function sendCode() {
    const email = document.getElementById('pass-email').value.trim();
    if (!email) { showToast('Please enter your email'); return; }
    showToast('Verification code sent to ' + email);
  }

  // ─── STAR RATING (review modal) ───────────────────────────────────────────────

  document.addEventListener('DOMContentLoaded', function () {
    const stars = document.querySelectorAll('#star-row i');
    stars.forEach(star => {
      star.addEventListener('click', function () {
        const val = parseInt(this.dataset.v);
        stars.forEach(s => s.classList.toggle('lit', parseInt(s.dataset.v) <= val));
      });
    });
  });

  // ─── BAG ITEM REMOVE ──────────────────────────────────────────────────────────

  function removeItem(btn) {
    if (!confirm('Remove this item from your bag?')) return;
    const label = btn.closest('label');
    const checkbox = label ? label.previousElementSibling : null;
    if (checkbox && checkbox.classList.contains('bag-check')) checkbox.remove();
    if (label) label.remove();
    showToast('Item removed.');
  }


  // Show Edit Profile by default, make all orders visible
  showSection('edit-profile', document.querySelector('.nav-item.active'));
  filterOrders('all', document.querySelector('.tab-btn[data-tab="all"]'));


  function orderReceived(btn) {
    showToast('Order confirmed as received!');
    btn.textContent = '✓ Received!';
    btn.style.background = '#34a853';
    btn.disabled = true;
  }

  function saveChanges(btn) {
    showToast('Profile saved!');
    const icon = btn.querySelector('i');
    const originalHTML = btn.innerHTML;
    btn.innerHTML = '<i  style="margin-right:6px;"></i>✓ Saved!';
    btn.style.background = '#34a853';
    btn.disabled = true;
    setTimeout(() => {
      btn.innerHTML = originalHTML;
      btn.style.background = '';
      btn.disabled = false;
    }, 2500);
  }


  // ─── LogOut Modal ──────────────────────────────────────────────────────────

  document.addEventListener('DOMContentLoaded', () => {
      const logoutModal = document.getElementById('logoutModal');
      const logoutBtn = document.getElementById('logoutBtn');
      const cancelLogout = document.getElementById('cancelLogout');
      const confirmLogout = document.getElementById('confirmLogout');

      logoutBtn.addEventListener('click', () => {
          openModal('logoutModal');
      });

      cancelLogout.addEventListener('click', () => {
          closeModal('logoutModal');
      });

      confirmLogout.addEventListener('click', () => {
          /* your logout logic ditooooooooo */
      });
  });

  codeInputs.forEach((input, index) => {

    input.addEventListener('input', () => {

        if(input.value.length === input.maxLength){

            const nextInput = codeInputs[index + 1];

            if(nextInput){
                nextInput.focus();
            }

        }

    });

    input.addEventListener('keydown', (e) => {

        // backspace para makabalik sa previous na field
        if(e.key === 'Backspace' && input.value === ""){

            const prevInput = codeInputs[index - 1];

            if(prevInput){
                prevInput.focus();
            }

        }

    });

});

window.openReviewModal = function (btn) {
  const reviewOrderItemInput = document.getElementById("reviewOrderItemID");

  if (!reviewOrderItemInput) {
    console.error("reviewOrderItemID input not found");
    return;
  }

  reviewOrderItemInput.value = btn.getAttribute("data-orderitemid");
  document.getElementById("reviewProductImg").src = btn.getAttribute("data-image");
  document.getElementById("reviewProductName").textContent = btn.getAttribute("data-productname");
  document.getElementById("reviewProductVariant").textContent = btn.getAttribute("data-variant");
  document.getElementById("reviewText").value = "";
  document.getElementById("reviewRating").value = "";

  document.querySelectorAll("#star-row i").forEach(star => {
    star.classList.remove("lit");
  });

  openModal("review-modal");
};

document.querySelectorAll("#star-row i").forEach(star => {
  star.addEventListener("click", function () {
    const rating = this.getAttribute("data-v");
    document.getElementById("reviewRating").value = rating;

    document.querySelectorAll("#star-row i").forEach(s => {
      s.classList.toggle("lit", parseInt(s.getAttribute("data-v")) <= parseInt(rating));
    });
  });
});