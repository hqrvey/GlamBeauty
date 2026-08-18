

function previewAvatar(event) {
    const file = event.target.files[0];
    if (!file) return;

    const imgURL = URL.createObjectURL(file);

    document.getElementById("avatarCircle").innerHTML =
        `<img src="${imgURL}">`;
}

function saveProfile(btn) {

    const formData = new FormData();

    formData.append("firstName", document.getElementById("firstName").value);
    formData.append("lastName", document.getElementById("lastName").value);
    formData.append("email", document.getElementById("email").value);
    formData.append("phoneNo", document.getElementById("phoneNo").value);
    formData.append("username", document.getElementById("username").value);

    const fileInput = document.getElementById("avatarInput");
    if (fileInput.files.length > 0) {
        formData.append("avatar", fileInput.files[0]);
    }

    console.log("USERNAME:", document.getElementById("username").value);
    
    fetch("updateProfile.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        const orig = btn.textContent;
        btn.textContent = '✓ Saved!';
        btn.style.background = '#34a853';
        setTimeout(() => {
            btn.textContent = orig;
            btn.style.background = '';

            location.reload();
        }, 1800);

    })
    .catch(err => console.error(err));
}

function uploadAvatar() {
    const fileInput = document.getElementById("avatarInput");

    if (!fileInput.files.length) return;

    const data = new FormData();
    data.append("avatar", fileInput.files[0]);

    fetch("uploadAvatar.php", {
        method: "POST",
        body: data
    })
    .then(res => res.text())
    .then(response => {
        console.log(response);

        // 🔥 update image instantly without reload
        const avatarCircle = document.getElementById("avatarCircle");
        const imgURL = URL.createObjectURL(fileInput.files[0]);

        avatarCircle.innerHTML = `<img src="${imgURL}">`;
    })
    .catch(err => console.error(err));
}