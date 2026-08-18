let lastChatJSON = "";

function insertQR(btn) {
    const inp = document.getElementById('msgInput');
    inp.value = btn.textContent.trim();
    inp.focus();
}

function getBotResponse(userMessage) {
    const msg = userMessage.toLowerCase();

    if (msg.includes("glam beauty")) {
    return "✨ Introducing Glam Beauty ✨ \n\nYour new go-to online destination for all things makeup 💄 \n\nFrom everyday essentials to glam must-haves, we’ve got everything you need to elevate your beauty routine. \n\nDiscover high-quality products, affordable finds, and curated collections made just for you 💕 \n\nStay connected and get the latest updates, promos, and beauty tips here: \n📸 Instagram: @[yourinstagram] \n📘 Facebook: [yourfacebookpage] \n🎵 TikTok: @[yourtiktok] \n\nThank you for supporting our small business 💖 \n\nLet’s make beauty effortless, one product at a time.";
    }


    if (msg.includes("payment methods")) {
    return "💳 Payment Methods Available 💳 \n\nWe made shopping easier and more convenient for you! 🛍️✨ \n\nYou can now pay using the following options: \n\n📱 GCash – Fast, secure, and cashless transactions anytime, anywhere \n🚚 Cash on Delivery (COD) – Pay when you receive your order at your doorstep \n\nWe aim to make your shopping experience smooth and hassle-free 💖 \n\nIf you have any questions about payments, feel free to message us anytime!";
    }

    return null;
}

function sendMessage() {
    const input = document.getElementById("msgInput");

    let userText = input.value.trim();
    if (userText === "") return;

    input.value = "";

    sendUserMessage(userText);

    const botReply = getBotResponse(userText);

    if (!botReply) return;

    const typingId = showTyping();

    setTimeout(() => {
    sendBotReply(botReply, typingId);
    }, randomDelay());
}

function sendUserMessage(userText) {
    const chatBox = document.getElementById("chatBox");

    chatBox.innerHTML += `<div class="userMsg">${userText}</div>`;
    chatBox.scrollTop = chatBox.scrollHeight;

    fetch("sendUserMessage.php", {
        method: "POST",
        headers: {
        "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "message=" + encodeURIComponent(userText)
    }).then(r => r.text())
    .then(console.log)
    .catch(console.error);
}

function showTyping() {
    const chatBox = document.getElementById("chatBox");

    const typingId = "typing-" + Date.now();

    chatBox.innerHTML += `
    <div class="botMsg" id="${typingId}">BeBot Beauty is typing...</div>
`;

    chatBox.scrollTop = chatBox.scrollHeight;

    return typingId;
}

function sendBotReply(botReply, typingId) {
    const chatBox = document.getElementById("chatBox");

    const typingElement = document.getElementById(typingId);

    if (typingElement) {
    typingElement.innerHTML = botReply;
    }

    fetch("sendAdminMessages.php", {
    method: "POST",
    headers: {
        "Content-Type": "application/x-www-form-urlencoded"
    },
    body: "message=" + encodeURIComponent(botReply)
    });

    chatBox.scrollTop = chatBox.scrollHeight;
}

function randomDelay() {
    return Math.floor(Math.random() * (2000 - 800 + 1)) + 800;
}

function loadChatHistory() {
    const chatBox = document.getElementById("chatBox");

    fetch("getMessages.php")
    .then(res => res.json())
    .then(data => {

        const newJSON = JSON.stringify(data);

        if (newJSON === lastChatJSON) return;
        lastChatJSON = newJSON;

        chatBox.innerHTML = "";

        data.forEach(msg => {
        if (msg.sender === "user") {
            chatBox.innerHTML += `<div class="userMsg">${msg.message}</div>`;
        } 
        else if (msg.sender === "bot") {
            chatBox.innerHTML += `<div class="botMsg">${msg.message}</div>`;
        } 
        else if (msg.sender === "admin") {
            chatBox.innerHTML += `<div class="adminMsg">${msg.message}</div>`;
        }
        });

        chatBox.scrollTop = chatBox.scrollHeight;
    });
}

document.addEventListener("DOMContentLoaded", function() {

    document.getElementById("msgInput").addEventListener("keypress", function(e) {
    if (e.key === "Enter") {
        sendMessage();
    }
    });

    loadChatHistory();

    setInterval(loadChatHistory, 2000);
});

document.addEventListener("DOMContentLoaded", function () {
  const msgBtn = document.getElementById("msgBtn");
  const msgPanel = document.getElementById("msgPanel");
  const bagBtn = document.getElementById("bagBtn");
  const closeBag = document.getElementById("closeBag");
  const bagOverlay = document.getElementById("bagOverlay");
  const bagPanel = document.getElementById("bagPanel");

  function syncChatPosition() {
    const bagOpen =
      (bagOverlay && bagOverlay.classList.contains("open")) ||
      (bagPanel && bagPanel.classList.contains("active"));

    if (bagOpen) {
      msgBtn && msgBtn.classList.add("bag-shift");
      msgPanel && msgPanel.classList.add("bag-shift");
    } else {
      msgBtn && msgBtn.classList.remove("bag-shift");
      msgPanel && msgPanel.classList.remove("bag-shift");
    }
  }

  if (bagBtn) {
    bagBtn.addEventListener("click", function () {
      setTimeout(syncChatPosition, 10);
    });
  }

  if (closeBag) {
    closeBag.addEventListener("click", function () {
      setTimeout(syncChatPosition, 10);
    });
  }

  if (bagOverlay) {
    bagOverlay.addEventListener("click", function (e) {
      if (e.target === bagOverlay) {
        setTimeout(syncChatPosition, 10);
      }
    });
  }

  syncChatPosition();
});