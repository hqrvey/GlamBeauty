// Open or close the side drawer form
function openForm(mode, productID, productName, category, price, stock, description, images, variants) {
    const panel   = document.getElementById('formPanel');
    const overlay = document.getElementById('drawerOverlay');

    // Reset all fields before opening
    document.getElementById('productName').value = '';
    document.getElementById('category').value    = '';
    document.getElementById('price').value        = '';
    document.getElementById('stock').value        = '';
    document.getElementById('description').value  = '';
    clearAllImages();
    clearVariants();

    // ALWAYS show the sections first (reset visibility)
    const variantsSection = document.getElementById('variantsWrap').closest('.form-section');
    const imagesSection = document.querySelector('.form-section .image-wrapper').closest('.form-section');
    
    if (variantsSection) variantsSection.style.display = 'block'; // or 'flex' depending on your CSS
    if (imagesSection) imagesSection.style.display = 'block';     // or 'flex'

    if (mode === 'edit') {
        document.getElementById('formTitle').textContent  = 'Edit Product';
        document.getElementById('formBadge').textContent  = productName ? 'Editing: ' + productName : 'Edit product';
        document.getElementById('submitBtn').innerHTML    = '<i class="fa-solid fa-floppy-disk"></i> Update Product';

        document.getElementById('productName').value = productName;
        document.getElementById('category').value = category;
        document.getElementById('price').value = price;
        document.getElementById('stock').value = stock;
        document.getElementById('description').value = description;

        /*console.log(images);
        images.forEach((img, i) => {
            console.log("Path:", img.path);

            const preview = document.getElementById(`preview${i}`);
            const box     = document.getElementById(`imgBox${i}`);
            const inner   = document.getElementById(`imgInner${i}`);

            preview.src = img.path;          // use the path directly
            preview.classList.add('visible');
            box.classList.add('has-image');
            inner.style.display = 'none';
        });*/
        
        

        populateVariants(variants);
        document.getElementById('inputMode').value = 'edit';
        document.getElementById('editProductID').value = productID;
        document.getElementById('variantsWrap').closest('.form-section').style.display = 'none';
        document.querySelector('.form-section .image-wrapper').closest('.form-section').style.display = 'none';
    } else {
        document.getElementById('formTitle').textContent  = 'Add Product';
        document.getElementById('formBadge').textContent  = 'New product';
        document.getElementById('submitBtn').innerHTML    = '<i class="fa-solid fa-floppy-disk"></i> Save Product';
        document.getElementById('inputMode').value = 'add';
    }
    
    panel.classList.add('visible');
    overlay.classList.add('show');
}

function populateVariants(variants) {
    const wrap = document.getElementById("variantsWrap");
    wrap.innerHTML = ""; // clear existing

    variants.forEach((variant, i) => {
        const variantEl = document.createElement("div");
        variantEl.classList.add("variant-item");

        // store data
        variantEl.dataset.color = variant.hexColor;
        variantEl.dataset.name  = variant.color;

        // markup
        variantEl.innerHTML = `
            <div class="variant-tag">
                <span style="width:10px;height:10px;border-radius:50%;background:${variant.hexColor};
                             border:1px solid rgba(0,0,0,0.12);flex-shrink:0;display:inline-block;"></span>
                ${variant.color}
                <button type="button" onclick="removeVariant(${i})">×</button>
            </div>
        `;

        wrap.appendChild(variantEl);
    });

    // keep your editingVariants array in sync
    editingVariants = [...variants];
}

function closeForm() {
    const panel = document.getElementById('formPanel');
    const overlay = document.getElementById('drawerOverlay');
    
    // Reset form to add mode defaults
    document.getElementById('productName').value = '';
    document.getElementById('category').value = '';
    document.getElementById('price').value = '';
    document.getElementById('stock').value = '';
    document.getElementById('description').value = '';
    document.getElementById('editProductID').value = '';
    document.getElementById('inputMode').value = 'add';
    
    // Show sections again (in case they were hidden by edit mode)
    const variantsSection = document.getElementById('variantsWrap').closest('.form-section');
    const imagesSection = document.querySelector('.form-section .image-wrapper').closest('.form-section');
    if (variantsSection) variantsSection.style.display = 'block';
    if (imagesSection) imagesSection.style.display = 'block';
    
    clearAllImages();
    clearVariants();
    
    panel.classList.remove('visible');
    overlay.classList.remove('show');
}

function handleSave(e) {
    e.preventDefault();

    const formData = new FormData();

    const prodID = document.getElementById('editProductID').value;
    const name        = document.getElementById('productName').value.trim();
    const category    = document.getElementById('category').value;
    const price       = document.getElementById('price').value.trim();
    const stock       = document.getElementById('stock').value.trim();
    const description = document.getElementById('description').value.trim();

    if (!name) {
        showFormStatus('Product name is required.', 'error');
        return;
    }
    if (!category) {
        showFormStatus('Please select a category.', 'error');
        return;
    }
    if (!price || isNaN(price) || Number(price) <= 0) {
        showFormStatus('Please enter a valid price.', 'error');
        return;
    }
    if (!stock || isNaN(stock) || Number(stock) < 0) {
        showFormStatus('Please enter a valid stock quantity.', 'error');
        return;
    }
    if (!description) {
        showFormStatus('Please add a product description.', 'error');
        return;
    }

    formData.append("productID", prodID);
    formData.append("productName", name);
    formData.append("category", category);
    formData.append("price", price);
    formData.append("stock", stock);
    formData.append("description", description);

    const imageInputs = document.querySelectorAll('input[type="file"][id^="imgInput"]');
    const variantInputs = document.querySelectorAll(".variant-item");
    const variants = [];

    imageInputs.forEach((input, index) => {
        if (input.files.length > 0) {
            // Append the file
            formData.append(`imgInput${index}`, input.files[0]);
        }
    });

    variantInputs.forEach(el => {
        const name = el.dataset.name;
        const color = el.dataset.color;
        variants.push({ name, color });
    });

    console.log("Collected variants:", variants);
    console.log("Number of variants:", variants.length);
    formData.append("variantsData", JSON.stringify(variants));
    console.log(variants);

    const mode = document.getElementById('inputMode').value;

    if(mode == 'add'){
        const mainPreview = document.getElementById('preview0');
        if (!mainPreview || !mainPreview.src || mainPreview.src === window.location.href) {
            showFormStatus('Please upload a main product photo.', 'error');
            return;
        }

        if (variants.length === 0) {
            showFormStatus("Please add at least one variant", "error");
            return;
        }

        fetch("addProduct.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.text())
        .then(data => {

            showFormStatus(data, "success");
            setTimeout(() => closeForm(), 2500);

            setTimeout(() => {
                window.location.reload();
            }, 500);
        })
        .catch(err => {
            console.error(err);
            showFormStatus("Error saving product", "error");
        });
    }
    else if (mode == 'edit'){
        fetch("editProduct.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.text())
        .then(data => {
            showFormStatus(data, "success");
            setTimeout(() => closeForm(), 2000);

            setTimeout(() => {
                window.location.reload();
            }, 2500);
        })
        .catch(err => {
            console.error(err);
            showFormStatus("Error saving product", "error");
        });
    }    
}

function showFormStatus(msg, type) {
    let statusEl = document.getElementById('formStatus');
    if (!statusEl) {
        statusEl = document.createElement('div');
        statusEl.id = 'formStatus';
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.parentNode.insertBefore(statusEl, submitBtn);
    }
    statusEl.textContent = msg;
    statusEl.className = 'form-status ' + type;

    clearTimeout(statusEl._timer);
    if (type === 'success') {
        statusEl._timer = setTimeout(() => statusEl.textContent = '', 2000);
    }
}

// Show the delete confirmation modal for the given product
function openDeleteModal(productName) {
    document.getElementById('deleteModalText').textContent =
        'Are you sure you want to delete "' + productName + '"? This action cannot be undone.';
    document.getElementById('deleteProductID').value = productID;
    document.getElementById('deleteModal').classList.add('show');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('show');
}

// Close the modal when clicking outside of it
document.getElementById('deleteModal').addEventListener('click', function (e) {
    if (e.target === this) closeDeleteModal();
});

// Trigger the hidden file input for the given image slot
function triggerUpload(index) {
    document.getElementById('imgInput' + index).click();
}

// Preview the selected image inside its upload box
function previewImage(event, index) {
    const file = event.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function (e) {
        const preview = document.getElementById('preview'  + index);
        const box     = document.getElementById('imgBox'   + index);
        const inner   = document.getElementById('imgInner' + index);
        preview.src = e.target.result;
        preview.classList.add('visible');
        box.classList.add('has-image');
        inner.style.display = 'none';
    };
    reader.readAsDataURL(file);
}

// Remove an image from its upload slot and reset it
function removeImage(event, index) {
    event.stopPropagation();
    const preview = document.getElementById('preview'  + index);
    const box     = document.getElementById('imgBox'   + index);
    const inner   = document.getElementById('imgInner' + index);
    preview.src = '';
    preview.classList.remove('visible');
    box.classList.remove('has-image');
    inner.style.display = '';
}

// Clear all three image slots at once
function clearAllImages() {
    [0, 1, 2].forEach(function(i) {
        const preview = document.getElementById('preview'  + i);
        const box     = document.getElementById('imgBox'   + i);
        const inner   = document.getElementById('imgInner' + i);
        if (preview) { preview.src = ''; preview.classList.remove('visible'); }
        if (box)     box.classList.remove('has-image');
        if (inner)   inner.style.display = '';
    });
}

var editingVariants = [];

function clearVariants() {
    editingVariants = [];
    renderVariants();
}

// Re-render the variant tags from the current array
function renderVariants() {
    const wrap = document.getElementById("variantsWrap");
  wrap.innerHTML = editingVariants.map((v, i) => `
    <div class="variant-item" data-name="${v.name}" data-color="${v.color}">
      <div class="variant-tag">
        <span style="width:10px;height:10px;border-radius:50%;background:${v.color};
                     border:1px solid rgba(0,0,0,0.12);flex-shrink:0;display:inline-block;"></span>
        ${v.name}
        <button type="button" onclick="removeVariant(${i})">×</button>
      </div>
      <!-- hidden file input for this variant -->
      <input type="file" id="imgInput${i}" hidden accept="image/*" onchange="previewImage(event,${i})">
      <img id="preview${i}" class="preview" />
    </div>
  `).join('');
}

function addVariant() {
    const input = document.getElementById("variantInput");
    const color = document.getElementById("color-input").value;
    const value = input.value.trim();

    if (!value){
        return;
    }

    const wrap = document.getElementById("variantsWrap");
    const index = wrap.children.length;
    
    const variantEl = document.createElement("div");
    variantEl.classList.add("variant-item");

    // store data here 👇
    variantEl.dataset.color = color;
    variantEl.dataset.name = value;

    // Build visible markup for the variant
    variantEl.innerHTML = `
        <div class="variant-tag">
            <span style="width:10px;height:10px;border-radius:50%;background:${color};
                         border:1px solid rgba(0,0,0,0.12);flex-shrink:0;display:inline-block;"></span>
            ${value}
            <button type="button" onclick="removeVariant(${index})">×</button>
        </div>
    `;

    // update array
    editingVariants.push({ name: value, color: color });

    console.log("Variant input value:", value);
    console.log("Color value:", color);
    console.log("Wrap element:", wrap);
    wrap.appendChild(variantEl);

    document.getElementById("variantInput").value = '';
}

function removeVariant(index) {
    editingVariants.splice(index, 1);
    renderVariants();
}

// Allow pressing Enter to quickly add a variant
document.getElementById('variantInput').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') { e.preventDefault(); addVariant(); }
});

// Toggle the sidebar and shift the main content accordingly
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
    document.getElementById('container').classList.toggle('shift');
}

function togglePicker() {
  document.getElementById('picker-panel').classList.toggle('open');
}

function applyColor(hex) {
  document.querySelector('.color-swatch').style.background = hex;
  document.getElementById('hex-display').textContent = hex.toUpperCase();
}

document.addEventListener('click', e => {
  if (!e.target.closest('.color-picker-wrap')) {
    document.getElementById('picker-panel').classList.remove('open');
  }
});

////////////////hereeeeeeeeeeeeeeeeeeeeeeeeeeeeee

// added currentColor to track selected color from picker
var editingVariants = [];
var currentColor = '#E91E8C';

function clearVariants() {
    editingVariants = [];
    renderVariants();
}

// renders dot indicator per variant using stored color
function renderVariants() {
    document.getElementById('variantsWrap').innerHTML = editingVariants.map(function(v, i) {
        return '<div class="variant-tag">' +
            '<span style="width:10px;height:10px;border-radius:50%;background:' + v.color + ';border:1px solid rgba(0,0,0,0.12);flex-shrink:0;display:inline-block;"></span>' +
            v.name +
            '<button type="button" onclick="removeVariant(' + i + ')">×</button>' +
        '</div>';
    }).join('');
}

/*//pushes object with name and color instead of plain string
function addVariant() {
    var input = document.getElementById('variantInput');
    var val   = input.value.trim();
    if (val) {
        editingVariants.push({ name: val, color: currentColor });
        input.value = '';
        renderVariants();
    }
}*/

function removeVariant(index) {
    editingVariants.splice(index, 1);
    renderVariants();
}

// Allow pressing Enter to quickly add a variant
document.getElementById('variantInput').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') { e.preventDefault(); addVariant(); }
});

// Toggle the sidebar and shift the main content accordingly
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
    document.getElementById('container').classList.toggle('shift');
}

function togglePicker() {
    document.getElementById('picker-panel').classList.toggle('open');
}

// saves currentColor when picker changes
function applyColor(hex) {
    currentColor = hex;
    document.querySelector('.color-swatch').style.background = hex;
    document.getElementById('hex-display').textContent = hex.toUpperCase();
}

document.addEventListener('click', e => {
    if (!e.target.closest('.color-picker-wrap')) {
        document.getElementById('picker-panel').classList.remove('open');
    }
});

const grouped = {};
data.forEach(row => {
    if(!grouped[row.productID]){
        grouped[row.productID] = {
            name: row.productName,
            variants: []
        }
    }

    grouped[row.productID].variants.push({
        name: row.variantName
    });
});

let html = "";
Object.values(grouped).forEach(row => {
    html += `
        <tr>
            <td>${row.name}</td>
            <td>

            </td>

        </tr>
    `
});

function searchProducts() {
    let timer;
    clearTimeout(timer);

    timer = setTimeout(() => {
        const value = document.getElementById("searchInput").value;

        fetch("search_product.php?search=" + encodeURIComponent(value))
            .then(res => res.text())
            .then(data => {
                document.querySelector("tbody").innerHTML = data;
            });
    }, 300);
}

function filterProducts(status) {
  let rows = document.querySelectorAll("#productTable tr");

  rows.forEach(row => {
    // Skip header rows
    if (row.querySelector("th")) return;

    // Status is column index 5
    let statusText = row.cells[5].textContent.trim().toLowerCase();
    let filterValue = status.trim().toLowerCase();

    if (filterValue === "all" || statusText === filterValue) {
      row.style.display = "";
    } else {
      row.style.display = "none";
    }
  });

  console.log(status);
}







