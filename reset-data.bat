@echo off
setlocal
cd /d "%~dp0"
set "PHPBIN=php"
if exist "%~dp0php\php.exe" set "PHPBIN=%~dp0php\php.exe"
echo Semua data akan dihapus dan diganti dengan data simulasi baru.
choice /M "Lanjutkan"
if errorlevel 2 goto end
"%PHPBIN%" artisan migrate:fresh --seed --force
echo Selesai. Jalankan start.bat untuk membuka aplikasi.
pause
:end
endlocal
