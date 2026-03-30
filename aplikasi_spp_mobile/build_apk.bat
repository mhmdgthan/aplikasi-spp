@echo off
echo ===================================
echo Building APK for ujikom_spp_mobile
echo ===================================
echo.

echo [1/3] Cleaning previous build...
call flutter clean

echo.
echo [2/3] Getting dependencies...
call flutter pub get

echo.
echo [3/3] Building APK...
call flutter build apk --release

echo.
echo ===================================
echo Build Complete!
echo APK Location: build\app\outputs\flutter-apk\app-release.apk
echo ===================================
pause