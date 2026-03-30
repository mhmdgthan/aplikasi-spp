@echo off
echo ===================================
echo Install Android SDK (Tanpa Android Studio)
echo ===================================
echo.

echo [1] Download Android Command Line Tools dari:
echo https://developer.android.com/studio#command-line-tools-only
echo.
echo [2] Extract ke: C:\Android\cmdline-tools\latest
echo.
echo [3] Set Environment Variables:
echo    ANDROID_HOME = C:\Android
echo    Path += %%ANDROID_HOME%%\cmdline-tools\latest\bin
echo    Path += %%ANDROID_HOME%%\platform-tools
echo.
echo [4] Jalankan command berikut:
echo    sdkmanager "platform-tools" "platforms;android-33" "build-tools;33.0.0"
echo    flutter doctor --android-licenses
echo.
echo [5] Build APK:
echo    flutter build apk --release
echo.
pause