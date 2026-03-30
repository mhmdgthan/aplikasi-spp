@echo off
echo ===================================
echo Setup Android SDK dan Build APK
echo ===================================

set "JAVA_HOME=C:\Program Files\Java\jdk-25"
set "PATH=%JAVA_HOME%\bin;%PATH%"
set "ANDROID_HOME=C:\Android"
set "PATH=%ANDROID_HOME%\platform-tools;%PATH%"

echo [1/4] Accept All Licenses...
cd C:\Android\cmdline-tools\latest\bin
(echo y & echo y & echo y & echo y & echo y & echo y & echo y & echo y) | call sdkmanager --licenses

echo.
echo [2/4] Install SDK Components...
call sdkmanager "platform-tools" "platforms;android-34" "build-tools;34.0.0"

echo.
echo [3/4] Configure Flutter...
cd /d %~dp0
call flutter config --android-sdk C:\Android

echo.
echo [4/4] Build APK...
call flutter build apk --release

echo.
echo ===================================
echo APK: build\app\outputs\flutter-apk\app-release.apk
echo ===================================
pause
