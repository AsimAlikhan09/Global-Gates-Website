/*
 * Global Gates — visitor chat widget.
 * Talks to the visitor chat endpoints and subscribes to the public
 * "chat.{uuid}" broadcast channel via pusher-js (lazy-loaded). Falls back to
 * polling when the websocket is unavailable.
 */
(function () {
    var root = document.querySelector('[data-gg-chat]');
    if (! root) return;

    var cfg;
    try { cfg = JSON.parse(root.getAttribute('data-config')); } catch (e) { return; }
    if (! cfg || ! cfg.enabled) return;

    var PLACEHOLDER = '00000000-0000-0000-0000-000000000000';
    var STORE = 'gg_chat_uuid';
    var TEASER = 'gg_chat_teaser_seen';

    var panel = root.querySelector('[data-gg-chat-panel]');
    var launcher = root.querySelector('[data-gg-chat-launcher]');
    var launcherDot = root.querySelector('[data-gg-chat-launcher-dot]');
    var teaser = root.querySelector('[data-gg-chat-teaser]');
    var viewForm = root.querySelector('[data-gg-chat-view="form"]');
    var viewThread = root.querySelector('[data-gg-chat-view="thread"]');
    var thread = root.querySelector('[data-gg-thread]');
    var startForm = root.querySelector('[data-gg-chat-start]');
    var sendForm = root.querySelector('[data-gg-chat-send]');
    var restart = root.querySelector('[data-gg-chat-restart]');
    var sendBody = root.querySelector('[data-gg-send-body]');
    var startError = root.querySelector('[data-gg-chat-error]');
    var sendError = root.querySelector('[data-gg-chat-send-error]');

    var uuid = null;
    try { uuid = localStorage.getItem(STORE); } catch (e) {}
    var lastId = 0;
    var rendered = {};
    var isOpen = false;
    var socket = null;
    var socketUp = false;
    var pollTimer = null;
    var typingEl = null;
    var closedNotice = false;

    function store(value) {
        try { value ? localStorage.setItem(STORE, value) : localStorage.removeItem(STORE); } catch (e) {}
    }
    function messagesUrl() { return cfg.messages.replace(PLACEHOLDER, uuid || PLACEHOLDER); }
    function scrollDown() { if (thread) thread.scrollTop = thread.scrollHeight; }

    function clone(kind) {
        var tpl = root.querySelector('[data-gg-chat-tpl="' + kind + '"]');
        return tpl ? tpl.content.firstElementChild.cloneNode(true) : null;
    }

    function timeLabel(value) {
        var d = value ? new Date(String(value).replace(' ', 'T')) : new Date();
        if (isNaN(d.getTime())) d = new Date();
        return d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    function removeTyping() {
        if (typingEl) { typingEl.remove(); typingEl = null; }
    }

    function appendMessage(msg) {
        if (! msg || typeof msg.id === 'undefined' || rendered[msg.id]) return;
        rendered[msg.id] = true;
        if (msg.id > lastId) lastId = msg.id;
        var node = clone(msg.sender === 'staff' ? 'staff' : 'visitor');
        if (! node) return;
        node.setAttribute('data-message-id', msg.id);
        node.querySelector('[data-body]').textContent = msg.body;
        node.querySelector('[data-time]').textContent = timeLabel(msg.created_at);
        removeTyping();
        thread.appendChild(node);
        scrollDown();
        if (msg.sender === 'staff' && ! isOpen) launcherDot.hidden = false;
    }

    function renderMessages(list) { (list || []).forEach(appendMessage); }

    function systemNotice(text) {
        if (closedNotice) return;
        closedNotice = true;
        var wrap = document.createElement('p');
        wrap.className = 'mx-auto rounded-full bg-marble px-3 py-1 text-center text-[11px] text-muted';
        wrap.textContent = text;
        thread.appendChild(wrap);
        scrollDown();
    }

    function setView(name) {
        viewForm.hidden = name !== 'form';
        viewThread.hidden = name !== 'thread';
    }

    function animate() {
        panel.classList.remove('gg-chat-pop');
        void panel.offsetWidth;
        panel.classList.add('gg-chat-pop');
    }

    function setOpen(next) {
        isOpen = next;
        launcher.setAttribute('aria-expanded', String(next));
        if (next) {
            panel.hidden = false;
            animate();
            hideTeaser();
            launcherDot.hidden = true;
            if (uuid) { setView('thread'); scrollDown(); sendBody.focus(); }
            else { setView('form'); }
            if (! socket) connectSocket();
            if (uuid) poll(true);
            schedulePoll();
        } else {
            panel.hidden = true;
            launcher.focus({ preventScroll: true });
            schedulePoll();
        }
    }

    function hideTeaser() {
        if (teaser) teaser.hidden = true;
        try { sessionStorage.setItem(TEASER, '1'); } catch (e) {}
    }

    /* ---- Broadcast ---- */

    function loadPusher(cb) {
        if (window.Pusher) { cb(); return; }
        var script = document.createElement('script');
        script.src = cfg.pusher;
        script.async = true;
        script.onload = cb;
        script.onerror = function () {};
        document.head.appendChild(script);
    }

    function connectSocket() {
        loadPusher(function () {
            if (! window.Pusher || ! cfg.key || ! uuid) return;
            socket = new window.Pusher(cfg.key, {
                wsHost: cfg.host,
                wsPort: cfg.port,
                wssPort: cfg.port,
                forceTLS: cfg.scheme === 'https',
                enabledTransports: cfg.scheme === 'https' ? ['ws', 'wss'] : ['ws'],
                disableStats: true,
            });
            socket.subscribe('chat.' + uuid).bind('message.sent', function (data) {
                renderMessages([{ id: data.id, sender: data.sender, body: data.body, created_at: data.created_at }]);
            });
            socket.connection.bind('state_change', function (states) {
                var was = socketUp;
                socketUp = states.current === 'connected';
                if (socketUp && ! was) poll(false); // catch up after reconnect
            });
        });
    }

    /* ---- Polling fallback ---- */

    function poll(silent) {
        if (socketUp || ! uuid) return Promise.resolve();
        return fetch(messagesUrl() + (lastId ? '?after=' + lastId : ''), { headers: { Accept: 'application/json' } })
            .then(function (response) {
                if (response.status === 404) { resetConversation(); return null; }
                return response.ok ? response.json() : null;
            })
            .then(function (data) {
                if (! data) return;
                renderMessages(data.messages);
                if (data.status === 'closed') {
                    systemNotice(cfg.closed);
                    sendForm.hidden = true;
                    restart.hidden = false;
                }
            })
            .catch(function () {});
    }

    function schedulePoll() {
        if (pollTimer) { clearTimeout(pollTimer); pollTimer = null; }
        if (! uuid) return;
        pollTimer = setTimeout(function () {
            poll(false).then(schedulePoll);
        }, isOpen ? cfg.pollOpen : cfg.pollClosed);
    }

    function resetConversation() {
        uuid = null; lastId = 0; rendered = {}; closedNotice = false;
        store(null);
        thread.innerHTML = '';
        setView('form');
        sendForm.hidden = false;
        restart.hidden = true;
        if (socket) { try { socket.disconnect(); } catch (e) {} socket = null; }
    }

    /* ---- Public actions ---- */

    launcher.addEventListener('click', function () { setOpen(! isOpen); });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && isOpen) setOpen(false);
    });
    root.querySelector('[data-gg-chat-close]').addEventListener('click', function () { setOpen(false); });

    restart.addEventListener('click', resetConversation);

    root.querySelector('[data-gg-chat-teaser-close]').addEventListener('click', hideTeaser);
    root.querySelector('[data-gg-chat-teaser-open]').addEventListener('click', function () { setOpen(true); });

    root.querySelectorAll('[data-gg-chip]').forEach(function (chip) {
        chip.addEventListener('click', function () {
            var first = startForm.querySelector('[data-gg-first-message]');
            first.value = chip.getAttribute('data-gg-chip');
            root.querySelectorAll('[data-gg-chip]').forEach(function (other) {
                other.setAttribute('aria-pressed', String(other === chip));
            });
            var empty = Array.prototype.find.call(startForm.querySelectorAll('[required]'), function (field) { return ! field.value; });
            (empty || first).focus();
        });
    });

    startForm.addEventListener('submit', function (event) {
        event.preventDefault();
        startError.hidden = true;
        var data = new FormData(startForm);
        var button = startForm.querySelector('button[type="submit"]');
        button.disabled = true;
        fetch(cfg.start, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({
                name: String(data.get('name') || '').trim(),
                phone: String(data.get('phone') || '').trim(),
                message: String(data.get('message') || '').trim(),
                started_from: location.pathname + location.search,
                website: String(data.get('website') || ''),
            }),
        }).then(function (response) {
            if (! response.ok) throw new Error('failed');
            return response.json();
        }).then(function (payload) {
            uuid = payload.uuid;
            store(uuid);
            lastId = 0; rendered = {}; closedNotice = false;
            setView('thread');
            renderMessages(payload.messages);
            if (! socket) connectSocket();
            schedulePoll();
        }).catch(function () {
            startError.textContent = cfg.error;
            startError.hidden = false;
        }).finally(function () { button.disabled = false; });
    });

    sendForm.addEventListener('submit', function (event) {
        event.preventDefault();
        var text = sendBody.value.trim();
        if (! text || ! uuid) return;
        sendError.hidden = true;
        sendBody.value = '';
        sendBody.style.height = 'auto';
        fetch(messagesUrl(), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({ body: text }),
        }).then(function (response) {
            if (! response.ok) throw new Error('failed');
            return response.json();
        }).then(function (payload) {
            appendMessage(payload.message);
        }).catch(function () {
            sendError.textContent = cfg.error;
            sendError.hidden = false;
        });
    });

    sendBody.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' && ! event.shiftKey) {
            event.preventDefault();
            if (sendForm.requestSubmit) sendForm.requestSubmit();
        }
    });
    sendBody.addEventListener('input', function () {
        sendBody.style.height = 'auto';
        sendBody.style.height = Math.min(sendBody.scrollHeight, 112) + 'px';
    });

    /* ---- Init ---- */

    if (uuid) {
        setView('thread');
        connectSocket();
        poll(true);
        schedulePoll();
    }

    var teaserSeen = false;
    try { teaserSeen = sessionStorage.getItem(TEASER) === '1'; } catch (e) {}
    if (! teaserSeen) {
        setTimeout(function () {
            if (! isOpen) {
                teaser.hidden = false;
                teaser.classList.remove('gg-chat-pop');
                void teaser.offsetWidth;
                teaser.classList.add('gg-chat-pop');
                setTimeout(function () { teaser.hidden = true; }, 9000);
            }
        }, 8000);
    }
})();
