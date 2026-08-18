// nav bar script
let navbar = document.querySelector('.main-navbar');
let scrollTimeout;

window.addEventListener('scroll', () => {
  // hide navbar while scrolling
  navbar.classList.add('hide');

  // clear previous timeout
  clearTimeout(scrollTimeout);

  // show navbar after 1 second of no scrolling
  scrollTimeout = setTimeout(() => {
    navbar.classList.remove('hide');
  }, 1000);
});

//////////// para sa messageeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeeee

function toggleMsgPanel(e) {
  if (e) e.stopPropagation(); 

  const panel = document.getElementById("msgPanel");

  if (panel.style.display === "flex") {
    panel.style.display = "none";
  } else {
    panel.style.display = "flex";
    loadMessages();

    setTimeout(() => {
      const chatBox = document.getElementById("chatBox");
      chatBox.scrollTop = chatBox.scrollHeight;
    }, 100);
  }
}

// SEND MESSAGE
function sendMessage() {
  const input = document.getElementById("msgInput");
  const message = input.value.trim();

  if (message === "") return;

  // show instantly
  addMessage(message, "user");

  // send to backend
  fetch("send_message.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: "message=" + encodeURIComponent(message)
  });

  input.value = "";
}

// ADD MESSAGE 
function addMessage(text, type) {
  const chatBox = document.getElementById("chatBox");

  const msg = document.createElement("div");
  msg.classList.add("message", type);
  msg.innerText = text;

  chatBox.appendChild(msg); 


  chatBox.scrollTop = chatBox.scrollHeight;
}

function loadMessages() {
  fetch("get_messages.php")
    .then(res => res.json())
    .then(data => {
      const chatBox = document.getElementById("chatBox");

      chatBox.innerHTML = "";

      data.forEach(msg => {
        const div = document.createElement("div");
        div.classList.add("message", msg.sender);
        div.innerText = msg.message;

        chatBox.appendChild(div);
      });

      chatBox.scrollTop = chatBox.scrollHeight;
    })
    .catch(err => console.log("ERROR:", err)); //para makita error
}

/*const loginModal = document.getElementById("loginModal");
const openLoginModal = document.getElementById("openLoginModal");
const closeLoginModal = document.getElementById("closeLoginModal");

openLoginModal.onclick = () => {
    loginModal.classList.add("active");
};

closeLoginModal.onclick = () => {
    loginModal.classList.remove("active");
};

function goToProfileOrShowLogin(event) {
  event.preventDefault();

  if (isLoggedIn) {
    window.location.href = "UserProfile.php";
  } else {
    document.getElementById("loginModal").classList.add("active");
  }
}*/

function goToProfileOrShowLogin(event) {
  event.preventDefault();

  const loginModal = document.getElementById("loginModal");

  console.log("isLoggedIn =", isLoggedIn);

  if (isLoggedIn) {
    window.location.href = "UserProfile.php";
  } 
  else if (loginModal) {
    loginModal.classList.add("active");
  }
}

/*document.addEventListener("DOMContentLoaded", function () {
  const closeLoginModal = document.getElementById("closeLoginModal");
  const loginModal = document.getElementById("loginModal");

  if (closeLoginModal) {
    closeLoginModal.addEventListener("click", function () {
      loginModal.classList.remove("active");
    });
  }

  if (loginModal) {
    loginModal.addEventListener("click", function (e) {
      if (e.target === loginModal) {
        loginModal.classList.remove("active");
      }
    });
  }
});*/

document.addEventListener("DOMContentLoaded", function () {
  const subscribeForm = document.getElementById("subscribeForm");
  const loginModal = document.getElementById("loginModal");
  const closeLoginModal = document.getElementById("closeLoginModal");
  const wishModal = document.getElementById("wishBtn");

  if (subscribeForm) {
    subscribeForm.addEventListener("submit", function (event) {
      if (!isLoggedIn) {
        event.preventDefault();
        if (loginModal) {
          loginModal.classList.add("active");
        }
      }
    });
  }

  if (closeLoginModal) {
    closeLoginModal.addEventListener("click", function () {
      if (loginModal) {
        loginModal.classList.remove("active");
      }
    });
  }

  if (loginModal) {
    loginModal.addEventListener("click", function (e) {
      if (e.target === loginModal) {
        loginModal.classList.remove("active");
      }
    });
  }
});

let toastTimer;
function showToast(msg) {
  const toast = document.getElementById('toast');
  document.getElementById('toast-msg').textContent = msg;
  toast.classList.add('show');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => toast.classList.remove('show'), 3000);
}