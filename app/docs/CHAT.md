# Live Chat (Laravel Reverb)

Real-time visitor ⇄ staff chat. The visitor widget and admin inbox work with a
running Reverb websocket **and** fall back to polling when it is unavailable, so
the feature is still usable on shared hosting without a Node/websocket process.

## 1. Install

```bash
composer require laravel/reverb
php artisan reverb:start      # dev
```

The application already references Reverb (config, event, channels). No extra
provider is needed in Laravel 12.

## 2. Environment

Add these to `.env` (see `.env.example`):

```dotenv
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=global-gates
REVERB_APP_KEY=your-public-key
REVERB_APP_SECRET=your-secret
REVERB_HOST=127.0.0.1          # public ws host seen by the browser
REVERB_PORT=8080
REVERB_SCHEME=http             # https behind TLS
REVERB_SERVER_HOST=0.0.0.0
REVERB_SERVER_PORT=8080
CHAT_ENABLED=true
```

Public pages are page-cached, so the widget markup only embeds the **public** ws
key (`config('chat.ws')`). The secret never leaves the server. `chat/*` endpoints
are CSRF-exempt in `bootstrap/app.php` (cached pages carry no token).

## 3. Supervisor (production process)

```ini
[program:reverb]
command=php /var/www/globalgates/artisan reverb:start --host=0.0.0.0 --port=8080
autostart=true
autorestart=true
user=www-data
redirect_stderr=true
stdout_logfile=/var/log/reverb.log
```

## 4. Nginx websocket proxy

Proxy the Reverb client endpoints (`/app` for websockets, `/apps` for the HTTP
API) to the Reverb server:

```nginx
location ~ ^/app[s]? {
    proxy_pass http://127.0.0.1:8080;
    proxy_http_version 1.1;
    proxy_set_header Upgrade $http_upgrade;
    proxy_set_header Connection "upgrade";
    proxy_set_header Host $host;
    proxy_set_header X-Real-IP $remote_addr;
    proxy_read_timeout 600s;
}
```

Set `REVERB_SCHEME=https` and use `wss://` when the site is served over TLS.

## 5. Shared hosting (no Reverb)

Leave `BROADCAST_CONNECTION=log` (or `null`) and simply skip the Supervisor
process. The widget polls `GET /chat/{uuid}/messages` (5s while open, 30s while
closed) and the admin inbox polls `/admin/chat/feed` (10s). Messages still arrive
— just without the sub-second push.
