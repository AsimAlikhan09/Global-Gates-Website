@echo off
setlocal
title Global Gates Consultant - Launcher
cd /d "%~dp0app"

echo ============================================================
echo   Global Gates Consultant - starting the full website
echo ============================================================
echo.

REM ---------------------------------------------------------- PHP
where php >nul 2>nul
if errorlevel 1 (
    echo [!] PHP 8.2+ was not found in PATH.
    echo     Install it from https://windows.php.net/download/ and try again,
    echo     or just open preview\index.html in Chrome to view the static preview.
    echo.
    pause
    exit /b 1
)
for /f "tokens=*" %%v in ('php -r "echo PHP_VERSION;"') do set PHPVER=%%v
echo [ok] PHP %PHPVER%

REM ------------------------------- SQLite driver (demo database)
set "PHP_EXT="
php -r "exit(extension_loaded('pdo_sqlite')?0:1);" >nul 2>nul
if errorlevel 1 (
    echo [..] pdo_sqlite not enabled in php.ini - enabling it for this run
    set "PHP_EXT=-d extension=pdo_sqlite -d extension=sqlite3"
)

REM ---------------------------------------------------------- .env
if not exist ".env" (
    echo [..] creating .env from .env.example
    copy /Y ".env.example" ".env" >nul
    php %PHP_EXT% artisan key:generate --force
)

REM ---------------------------------------------------- Composer
if not exist "vendor\autoload.php" (
    where composer >nul 2>nul
    if errorlevel 1 (
        echo [!] Composer is required to install PHP dependencies.
        echo     Install it from https://getcomposer.org/download/ and try again.
        echo.
        pause
        exit /b 1
    )
    echo [..] composer install
    call composer install --no-interaction
)

REM --------------------------------------------- Node + assets
where npm >nul 2>nul
if errorlevel 1 (
    echo [!] Node.js is required to build the CSS/JS assets.
    echo     Install it from https://nodejs.org/ and try again.
    echo.
    pause
    exit /b 1
)
if not exist "node_modules" (
    echo [..] npm install
    call npm install
)
echo [..] npm run build
call npm run build
if errorlevel 1 (
    echo [!] Asset build failed.
    pause
    exit /b 1
)

REM -------------------------------------------------- Database
echo [..] migrate + seed (demo data)
php %PHP_EXT% artisan migrate:fresh --seed --force
if errorlevel 1 (
    echo [!] Database setup failed.
    pause
    exit /b 1
)

REM -------------------------------------------- Serve + Chrome
echo.
echo ============================================================
echo   Server starting on http://127.0.0.1:8000
echo   A minimised window runs the server - close it to stop.
echo   Admin demo login:  admin@globalgates.test / password
echo ============================================================
echo.
start "Global Gates server" /min php %PHP_EXT% artisan serve --host=127.0.0.1 --port=8000
timeout /t 3 /nobreak >nul

where chrome >nul 2>nul
if errorlevel 1 (
    start "" "http://127.0.0.1:8000"
) else (
    start "" chrome "http://127.0.0.1:8000"
)

echo The website is running. Press any key to stop the server.
pause >nul
taskkill /f /im php.exe >nul 2>nul
endlocal
