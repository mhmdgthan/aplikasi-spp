@echo off
:menu
cls
echo ========================================
echo   UJIKOM SPP MOBILE - MENU UTAMA
echo ========================================
echo.
echo 1. Cek IP Address Komputer
echo 2. Build APK untuk HP
echo 3. Jalankan di HP via USB (Debug Mode)
echo 4. Buka Panduan Lengkap
echo 5. Panduan Koneksi (Komputer Pakai Kabel)
echo 6. Exit
echo.
echo ========================================
set /p choice="Pilih menu (1-6): "

if "%choice%"=="1" goto cek_ip
if "%choice%"=="2" goto build_apk
if "%choice%"=="3" goto run_debug
if "%choice%"=="4" goto panduan
if "%choice%"=="5" goto koneksi_kabel
if "%choice%"=="6" goto exit

echo Pilihan tidak valid!
timeout /t 2 >nul
goto menu

:cek_ip
cls
echo ========================================
echo CEK IP ADDRESS KOMPUTER
echo ========================================
echo.
echo IP Address komputer kamu:
echo.
for /f "tokens=2 delims=:" %%a in ('ipconfig ^| findstr /c:"IPv4 Address"') do (
    echo %%a
)
echo.
echo Gunakan IP ini di api_config.dart
echo Contoh: http://192.168.1.119:8000/api
echo.
pause
goto menu

:build_apk
cls
echo ========================================
echo BUILDING APK
echo ========================================
echo.
echo [1/3] Cleaning...
call flutter clean
echo.
echo [2/3] Getting dependencies...
call flutter pub get
echo.
echo [3/3] Building APK...
call flutter build apk --release
echo.
echo ========================================
echo Build Complete!
echo APK: build\app\outputs\flutter-apk\app-release.apk
echo ========================================
echo.
pause
goto menu

:run_debug
cls
echo ========================================
echo RUNNING ON CONNECTED DEVICE
echo ========================================
echo.
echo Pastikan:
echo - HP terhubung via USB
echo - USB Debugging aktif
echo - Backend Laravel running
echo.
pause
call flutter run
pause
goto menu

:panduan
cls
start PANDUAN_AKSES_DI_HP.txt
goto menu

:koneksi_kabel
cls
start CARA_KONEKSI_KOMPUTER_KABEL.txt
goto menu

:exit
exit
