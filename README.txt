====================================================================
 GLOBAL GATES CONSULTANT - WEBSITE PACKAGE
====================================================================

This folder contains the finished website in two forms:

  * a static PREVIEW you can open instantly in Chrome (no setup), and
  * the full Laravel website (with the admin panel) if you want to run it.


--------------------------------------------------------------------
 1. VIEW THE PREVIEW (no setup - fastest)
--------------------------------------------------------------------
Open  OPEN-ME-FIRST.html  in Chrome, click "View Preview",
or simply double-click:

    preview\index.html

The preview is the complete public website in English and Urdu
(including right-to-left layout). No PHP, no database, no internet
required. The eligibility check, country/program pages and the
booking form are clickable demos that run entirely in the browser.

A "Preview mode" ribbon is shown at the bottom of every page.

The ADMIN PANEL and the CASE TRACKER are not part of the preview -
they need a running server. They are available in the full version.


--------------------------------------------------------------------
 2. RUN THE FULL WEBSITE (with admin panel + case tracker)
--------------------------------------------------------------------
Requirements:  PHP 8.2+  and  Node.js  (Composer only for the first
install). The demo database uses SQLite, so no database server is
needed.

  Windows:        double-click  START-WEBSITE.bat
  macOS / Linux:  run           ./START-WEBSITE.sh

The script will:
  - create .env and an application key
  - install PHP + Node dependencies
  - build the CSS/JS assets
  - create and seed the demo database
  - start the server and open http://127.0.0.1:8000 in Chrome

Admin demo login:
    URL:       http://127.0.0.1:8000/admin
    Email:     admin@globalgates.test
    Password:  password

Case tracker demo codes (seeded): GG-DEMO-0001, GG-DEMO-0002, GG-DEMO-0003.


--------------------------------------------------------------------
 3. FOLDER MAP
--------------------------------------------------------------------
GlobalGates-Website\
  OPEN-ME-FIRST.html    online landing page (English + Urdu)
  START-WEBSITE.bat     Windows launcher
  START-WEBSITE.sh      macOS / Linux launcher
  README.txt            this file
  preview\              static preview (open index.html in Chrome)
    index.html          home page
    *.html              every public page (en + ur)
    assets\             built css, js, fonts, images
  app\                  the complete Laravel project
    app\  routes\  resources\  database\  public\  config\  ...
    docs\PROGRESS.md    build progress + intentional rule exceptions
    README.md           developer readme
    scripts\            preview build tooling


--------------------------------------------------------------------
 4. REGENERATE THE PREVIEW
--------------------------------------------------------------------
Inside the app\ folder:

    npm run preview

This starts the app, crawls every public page in English and Urdu and
rewrites all links and assets so the result works from file:// .
Output goes to ..\preview\ . (An artisan helper, `php artisan
preview:data`, supplies the demo data used by the eligibility demo.)


--------------------------------------------------------------------
 5. LAUNCH TODO (things to do before going live)
--------------------------------------------------------------------
These were intentionally left as placeholders (not part of this build):

  [ ] Real licence / registration number        (settings table)
  [ ] Real phone + WhatsApp number              (settings table)
  [ ] Real company address, email, social links (settings table)
  [ ] Real photos: team, office, success stories
  [ ] Final success-story + testimonial copy (with client consent)
  [ ] Email (SMTP) credentials                  (MAIL_* in .env)
  [ ] Real WhatsApp / SMS API keys              (WHATSAPP_* in .env)
  [ ] Admin alert email                         (ADMIN_ALERT_EMAIL in .env)
  [ ] Production .env: APP_ENV=production, APP_DEBUG=false, new APP_KEY,
      MySQL (or other) database credentials
  [ ] Domain, DNS, hosting, SSL certificate, Cloudflare
  [ ] Queue worker + scheduler running on the server
  [ ] Analytics IDs (GA4 / Meta Pixel) if required
  [ ] Payment gateway (future phase - not in launch scope)

See app\docs\PROGRESS.md for the full build history and test results.
