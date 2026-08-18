    function selectConv(el) {
            document.querySelectorAll('.conv-item').forEach(i => i.classList.remove('active', 'unread'));
            el.classList.add('active');
        }

        function insertQR(btn) {
            const inp = document.getElementById('msgInput');
            inp.value = btn.textContent.trim();
            inp.focus();
        }

        function sendMessage() {
            const inp = document.getElementById('msgInput');
            const text = inp.value.trim();
            if (!text) return;
            const container = document.getElementById('chatMessages');
            const time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            const wrap = document.createElement('div');
            wrap.className = 'bubble-wrap admin-wrap';
            wrap.innerHTML = `
        <div class="conv-avatar bubble-avatar admin-av">
          <span class="ini">SG</span>
        </div>
        <div class="bubble-col">
          <div class="bubble">${text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')}</div>
          <div class="bubble-meta">${time} · Sent</div>
        </div>`;
            container.appendChild(wrap);
            container.scrollTop = container.scrollHeight;
            inp.value = '';
            inp.style.height = 'auto';
        }

        document.getElementById('msgInput').addEventListener('keydown', e => {
            if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMessage(); }
        });

        document.getElementById('msgInput').addEventListener('input', function () {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 80) + 'px';
        });

        document.querySelectorAll('.conv-tab').forEach(tab => {
            tab.addEventListener('click', () => {
                document.querySelectorAll('.conv-tab').forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
            });
        });