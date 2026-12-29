@echo off
setlocal
title BrewCare - server lokal
cd /d "%~dp0"

rem ---- Pilih PHP: folder php\ di dalam proyek, atau PHP yang sudah ada di PATH (Laragon/XAMPP) ----
set "PHPBIN=php"
if not exist "%~dp0php\php.exe" goto checkphp
set "PHPBIN=%~dp0php\php.exe"
if exist "%~dp0php\php.ini" goto checkphp
echo Menyiapkan php.ini ...
> "%~dp0php\php.ini" echo extension_dir="%~dp0php\ext"
>> "%~dp0php\php.ini" echo extension=pdo_sqlite
>> "%~dp0php\php.ini" echo extension=sqlite3
>> "%~dp0php\php.ini" echo extension=mbstring
>> "%~dp0php\php.ini" echo extension=fileinfo
>> "%~dp0php\php.ini" echo extension=openssl
>> "%~dp0php\php.ini" echo extension=gd
>> "%~dp0php\php.ini" echo extension=curl
>> "%~dp0php\php.ini" echo memory_limit=512M
>> "%~dp0php\php.ini" echo upload_max_filesize=8M
>> "%~dp0php\php.ini" echo post_max_size=10M
>> "%~dp0php\php.ini" echo date.timezone=Asia/Jakarta

:checkphp
"%PHPBIN%" -r "exit(PHP_VERSION_ID >= 80200 ? 0 : 1);" >nul 2>&1
if errorlevel 1 goto nophp
"%PHPBIN%" -r "exit(extension_loaded('pdo_sqlite') && extension_loaded('mbstring') && extension_loaded('fileinfo') ? 0 : 1);"
if errorlevel 1 goto noext

if not exist "database\database.sqlite" type nul > "database\database.sqlite"
echo Menyiapkan database (pertama kali sekitar 10 detik) ...
"%PHPBIN%" artisan app:setup
if errorlevel 1 goto failed

:run
"%PHPBIN%" artisan pm:generate
echo.
echo  BrewCare berjalan di http://localhost:8000
echo  Biarkan jendela ini terbuka selama aplikasi dipakai. Tekan Ctrl+C untuk berhenti.
echo.
start "" "http://localhost:8000"
"%PHPBIN%" artisan serve --host=127.0.0.1 --port=8000
goto end

:nophp
echo.
echo  PHP 8.2 atau lebih baru tidak ditemukan.
echo  Ikuti langkah 1 di README.md: unduh PHP untuk Windows, lalu ekstrak ke folder "php" di dalam folder ini.
echo.
pause
goto end

:noext
echo.
echo  Ekstensi PHP pdo_sqlite, mbstring, atau fileinfo belum aktif.
echo  Jika memakai folder php\ bawaan, hapus file php\php.ini lalu jalankan start.bat lagi.
echo  Jika memakai Laragon/XAMPP, aktifkan ekstensi tersebut di php.ini.
echo.
pause
goto end

:failed
echo.
echo  Gagal menyiapkan database. Lihat pesan di atas.
pause

:end
endlocal
