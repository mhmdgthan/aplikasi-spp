@echo off
echo ========================================
echo INSTALL APK VIA USB
echo ========================================
echo.
echo Pastikan:
echo 1. HP terhubung via USB
echo 2. USB Debugging aktif di HP
echo 3. Izinkan debugging saat popup muncul di HP
echo.
pause

cd /d "%~dp0"
flutter install

echo.
echo Aplikasi sudah terinstall!
echo Cek error: flutter logs
pause
