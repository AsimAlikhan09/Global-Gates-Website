/*
 * Global Gates — admin chat notifier.
 * Subscribes to the private "chat.staff" channel for new messages and falls
 * back to polling GET admin/chat/feed when the websocket is unavailable.
 */
(function () {
    var cfg = window.GGChatConfig;
    if (! cfg || ! cfg.enabled) return;

    var api = {
        conversationUuid: null,
        _all: [],
        _visitor: [],
        onMessage: function (cb) { api._all.push(cb); },
        onVisitorMessage: function (cb) { api._visitor.push(cb); },
    };
    window.GGChatAdmin = api;

    var seen = {};
    var lastId = null;
    var socketUp = false;

    function handle(data, silent) {
        if (! data || typeof data.id === 'undefined' || seen[data.id]) return;
        seen[data.id] = true;
        if (lastId === null || data.id > lastId) lastId = data.id;

        api._all.forEach(function (cb) { cb(data); });

        if (data.sender === 'visitor') {
            api._visitor.forEach(function (cb) { cb(data); });
            if (! silent && api.conversationUuid !== data.conversation_uuid) {
                beep();
                toast(data.visitor_name || 'New chat', data.body);
            }
        }
    }

    function beep() {
        try {
            var ctx = new (window.AudioContext || window.webkitAudioContext)();
            var osc = ctx.createOscillator();
            var gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.type = 'sine';
            osc.frequency.value = 880;
            gain.gain.setValueAtTime(0.001, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.14, ctx.currentTime + 0.02);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.4);
            osc.start();
            osc.stop(ctx.currentTime + 0.42);
        } catch (e) { /* audio may be blocked before first interaction */ }
    }

    function toast(title, body) {
        var wrap = document.getElementById('gg-admin-toasts');
        if (! wrap) {
            wrap = document.createElement('div');
            wrap.id = 'gg-admin-toasts';
            wrap.className = 'fixed bottom-5 end-5 z-50 flex w-80 max-w-[85vw] flex-col gap-2';
            document.body.appendChild(wrap);
        }
        var card = document.createElement('a');
        card.href = cfg.index;
        card.className = 'block rounded-xl border border-slate-200 bg-white p-4 shadow-lg transition hover:border-royal';
        var head = document.createElement('p');
        head.className = 'text-sm font-semibold text-navy';
        head.textContent = title;
        var copy = document.createElement('p');
        copy.className = 'mt-0.5 line-clamp-2 text-xs text-slate-500';
        copy.textContent = body || '';
        card.appendChild(head);
        card.appendChild(copy);
        wrap.appendChild(card);
        setTimeout(function () { card.remove(); }, 8000);
    }

    function connect() {
        if (! window.Pusher || ! cfg.key) return;
        var pusher = new window.Pusher(cfg.key, {
            wsHost: cfg.host,
            wsPort: cfg.port,
            wssPort: cfg.port,
            forceTLS: cfg.scheme === 'https',
            enabledTransports: cfg.scheme === 'https' ? ['ws', 'wss'] : ['ws'],
            disableStats: true,
            authEndpoint: '/broadcasting/auth',
        });
        pusher.subscribe('private-chat.staff').bind('message.sent', function (data) {
            handle(data, false);
        });
        pusher.connection.bind('state_change', function (states) {
            socketUp = states.current === 'connected';
        });
    }

    function poll() {
        if (socketUp) return;
        fetch(cfg.feed + (lastId === null ? '' : '?after=' + lastId), { headers: { Accept: 'application/json' } })
            .then(function (response) { return response.ok ? response.json() : null; })
            .then(function (data) {
                if (! data) return;
                var initial = lastId === null;
                data.messages.forEach(function (msg) {
                    if (initial) {
                        if (lastId === null || msg.id > lastId) lastId = msg.id;
                        seen[msg.id] = true;
                        return;
                    }
                    handle({
                        id: msg.id,
                        sender: 'visitor',
                        conversation_uuid: msg.conversation_uuid,
                        visitor_name: msg.visitor_name,
                        body: msg.body,
                        created_at: msg.created_at,
                    }, false);
                });
            })
            .catch(function () {});
    }

    connect();
    poll();
    setInterval(poll, 10000);
})();
