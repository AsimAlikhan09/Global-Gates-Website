/*
 * Build a static, file://-safe preview of the public website.
 *
 *   npm run preview          (from the app/ folder)
 *
 * What it does:
 *   1. boots `php artisan serve` on a private port,
 *   2. crawls every public page in English and Urdu (session locale switch),
 *   3. rewrites all links and asset URLs to flat relative paths,
 *   4. injects a "Preview mode" ribbon and a small client-side demo script,
 *   5. copies the compiled CSS/JS/fonts so nothing points at localhost or a CDN.
 *
 * Output: ../preview/ (index.html and friends).
 */
import { execFileSync, spawn } from 'node:child_process';
import { cpSync, existsSync, mkdirSync, readFileSync, rmSync, writeFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import path from 'node:path';

const scriptDir = path.dirname(fileURLToPath(import.meta.url));
const appRoot = path.resolve(scriptDir, '..');
const previewRoot = path.resolve(appRoot, '..', 'preview');
const toolingDir = path.join(scriptDir, 'preview');

const phpBin = process.env.PHP_BIN ?? 'php';
const port = process.env.PREVIEW_PORT ?? '8123';
const origin = `http://127.0.0.1:${port}`;

/* ------------------------------------------------------------------ PHP */

function sqliteFlags() {
    let connection = 'sqlite';
    const envPath = path.join(appRoot, '.env');
    if (existsSync(envPath)) {
        const match = readFileSync(envPath, 'utf8').match(/^DB_CONNECTION\s*=\s*([\w-]+)/m);
        if (match) connection = match[1];
    }
    if (connection !== 'sqlite') return [];

    const loaded = execFileSync(phpBin, ['-r', "echo extension_loaded('pdo_sqlite')?'1':'0';"], { encoding: 'utf8' }).trim();
    return loaded === '1' ? [] : ['-d', 'extension=pdo_sqlite', '-d', 'extension=sqlite3'];
}

const phpFlags = sqliteFlags();

function artisan(args) {
    return execFileSync(phpBin, [...phpFlags, 'artisan', ...args], {
        cwd: appRoot,
        encoding: 'utf8',
        maxBuffer: 64 * 1024 * 1024,
    });
}

/* --------------------------------------------------------------- crawling */

const jar = new Map();

function cookieHeader() {
    return [...jar].map(([k, v]) => `${k}=${v}`).join('; ');
}

function collectCookies(res) {
    const list = typeof res.headers.getSetCookie === 'function' ? res.headers.getSetCookie() : [];
    for (const raw of list) {
        const [pair] = raw.split(';');
        const i = pair.indexOf('=');
        if (i > 0) jar.set(pair.slice(0, i).trim(), pair.slice(i + 1).trim());
    }
}

async function fetchPage(pathname) {
    const res = await fetch(origin + pathname, {
        headers: { cookie: cookieHeader() },
        redirect: 'manual',
    });
    collectCookies(res);
    return res;
}

async function waitForServer(timeoutMs = 40000) {
    const deadline = Date.now() + timeoutMs;
    while (Date.now() < deadline) {
        try {
            const res = await fetch(origin + '/', { redirect: 'manual', signal: AbortSignal.timeout(8000) });
            if (res.status > 0 && res.status < 500) return;
            if (res.status >= 500) throw new Error(`The app returned HTTP ${res.status} - check storage/logs/laravel.log`);
        } catch (error) {
            if (error && String(error.message).includes('The app returned HTTP')) throw error;
        }
        await new Promise((resolve) => setTimeout(resolve, 400));
    }
    throw new Error(`Timed out waiting for ${origin}`);
}

/* The built-in server must be started directly: `php artisan serve` spawns a
 * child PHP process that does not inherit the `-d extension=…` flags, which
 * would break the SQLite demo database when pdo_sqlite is not in php.ini. */
function spawnServer() {
    const router = path.resolve(
        appRoot,
        'vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php',
    );
    return spawn(phpBin, [...phpFlags, '-S', `127.0.0.1:${port}`, router], {
        cwd: path.join(appRoot, 'public'),
        stdio: ['ignore', 'pipe', 'pipe'],
    });
}

/* ------------------------------------------------------- URL bookkeeping */

const flatName = (pathname) => (pathname === '/' ? 'index' : pathname.replace(/^\//, '').replace(/\//g, '-'));

const fileFor = (pathname, locale) => `${locale === 'ur' ? 'ur-' : ''}${flatName(pathname)}.html`;

function mapLink(rawHref, locale, currentPath, allPaths) {
    const href = rawHref.trim();

    if (href === '') return fileFor('/', locale);
    if (href.startsWith('#')) return href;
    if (href.startsWith('assets/')) return href;
    if (/^(https?:)?\/\//i.test(href)) return href;
    if (/^(mailto:|tel:|data:|javascript:)/i.test(href)) return href;

    let rest = href;
    let hash = '';
    const hashAt = rest.indexOf('#');
    if (hashAt !== -1) {
        hash = rest.slice(hashAt);
        rest = rest.slice(0, hashAt);
    }
    const queryAt = rest.indexOf('?');
    if (queryAt !== -1) rest = rest.slice(0, queryAt);
    if (rest === '') return href;

    if (rest === '/lang/ur') return fileFor(currentPath, 'ur') + hash;
    if (rest === '/lang/en') return fileFor(currentPath, 'en') + hash;

    if (rest.startsWith('/admin')) return 'full-version.html#admin' + hash;
    if (rest.startsWith('/case-tracker')) return 'full-version.html#tracker' + hash;
    if (rest === '/sitemap.xml' || rest === '/robots.txt') return 'full-version.html' + hash;

    if (allPaths.has(rest)) return fileFor(rest, locale) + hash;

    return 'full-version.html' + hash;
}

const RIBBON =
    '<div class="gg-preview-ribbon"><span class="gg-dot"></span>' +
    '<span>Preview mode — static demo (forms are simulated).</span>' +
    '<a href="full-version.html">Admin &amp; case tracker: full version</a></div>';

function transformHtml(html, pathname, locale, allPaths, schema) {
    let out = html;

    // 1. Strip the local origin so nothing points at localhost.
    out = out.split(origin + '/').join('/');
    out = out.split(origin).join('');

    // 2. Asset URLs -> relative.
    out = out.replace(/(["'(])\/build\//g, '$1assets/build/');
    out = out.replace(/(["'(])\/vendor\//g, '$1assets/vendor/');

    // 3. Internal links -> flat preview files.
    out = out.replace(/href="([^"]*)"/g, (match, value) => `href="${mapLink(value, locale, pathname, allPaths)}"`);

    // 4. Forms are simulated client-side.
    out = out.replace(/<form\b[^>]*\baction="[^"]*"/g, (match) => match.replace(/action="[^"]*"/, 'action="#"'));

    // 5. Inject preview styling, the eligibility demo data and the ribbon.
    if (out.includes('</head>')) {
        out = out.replace('</head>', '    <link rel="stylesheet" href="assets/preview.css">\n</head>');
    }

    const scripts = [];
    if (schema) {
        scripts.push(`<script id="gg-elig-data" type="application/json">${JSON.stringify(schema)}</script>`);
    }
    scripts.push('<script src="assets/preview.js" defer></script>');
    scripts.push(RIBBON);

    if (out.includes('</body>')) {
        out = out.replace('</body>', scripts.join('\n') + '\n</body>');
    } else {
        out += scripts.join('\n');
    }

    return out;
}

/* ------------------------------------------------------------------ main */

async function main() {
    console.log('• reading seed data…');
    const raw = artisan(['preview:data']);
    const data = JSON.parse(raw.slice(raw.indexOf('{'), raw.lastIndexOf('}') + 1));

    const staticPaths = [
        '/', '/about', '/services', '/success-stories', '/blog', '/contact', '/book',
        '/legal/privacy', '/legal/terms', '/legal/disclaimer',
    ];

    const paths = [
        ...staticPaths,
        ...data.countries.map((c) => `/countries/${c.slug}`),
        ...data.programs.map((p) => `/programs/${p.slug}`),
        ...data.programs.map((p) => `/eligibility/${p.slug}`),
        ...data.posts.map((p) => `/blog/${p.slug}`),
    ];
    const allPaths = new Set(paths);

    function schemaFor(pathname) {
        if (!pathname.startsWith('/eligibility/')) return null;
        const slug = pathname.slice('/eligibility/'.length);
        const program = data.programs.find((p) => p.slug === slug);
        if (!program) return null;
        const form = data.forms.find((f) => f.program_id === program.id);
        if (!form) return null;
        return {
            program: program.slug,
            fields: data.fields
                .filter((f) => f.form_id === form.id)
                .map((f) => ({ key: f.key, label: f.label, weight: f.weight, rules: f.rules })),
        };
    }

    console.log('• preparing output folder…');
    rmSync(previewRoot, { recursive: true, force: true });
    mkdirSync(previewRoot, { recursive: true });
    mkdirSync(path.join(previewRoot, 'assets'), { recursive: true });

    cpSync(path.join(appRoot, 'public', 'build'), path.join(previewRoot, 'assets', 'build'), { recursive: true });
    cpSync(path.join(appRoot, 'public', 'vendor'), path.join(previewRoot, 'assets', 'vendor'), { recursive: true });
    cpSync(path.join(toolingDir, 'preview.css'), path.join(previewRoot, 'assets', 'preview.css'));
    cpSync(path.join(toolingDir, 'preview.js'), path.join(previewRoot, 'assets', 'preview.js'));
    cpSync(path.join(toolingDir, 'full-version.html'), path.join(previewRoot, 'full-version.html'));

    console.log(`• starting the built-in PHP server on ${origin}…`);
    const server = spawnServer();
    server.stdout.on('data', () => {});
    server.stderr.on('data', () => {});

    const failures = [];

    try {
        await waitForServer();

        for (const locale of ['en', 'ur']) {
            await fetchPage(locale === 'ur' ? '/lang/ur' : '/lang/en');
            console.log(`• crawling ${locale.toUpperCase()}…`);

            for (const pathname of paths) {
                const res = await fetchPage(pathname);
                if (res.status !== 200) {
                    failures.push(`${locale} ${pathname} -> HTTP ${res.status}`);
                    continue;
                }
                const html = await res.text();
                writeFileSync(
                    path.join(previewRoot, fileFor(pathname, locale)),
                    transformHtml(html, pathname, locale, allPaths, schemaFor(pathname)),
                    'utf8',
                );
            }
        }
    } finally {
        try {
            if (process.platform === 'win32') {
                spawn('taskkill', ['/pid', String(server.pid), '/f', '/t']);
            } else {
                server.kill('SIGTERM');
            }
        } catch {
            /* ignore */
        }
    }

    if (failures.length) {
        console.warn('\n• pages that did not return 200:');
        failures.forEach((f) => console.warn(`   - ${f}`));
    }

    const pages = 2 * paths.length;
    console.log(`\n✔ preview built: ${pages} pages + assets -> ${previewRoot}`);
    console.log('  open preview/index.html in Chrome.');
}

main().catch((error) => {
    console.error('\n✖ preview build failed:', error.message);
    process.exitCode = 1;
});
