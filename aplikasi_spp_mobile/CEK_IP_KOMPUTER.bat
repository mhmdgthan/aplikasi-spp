@echo off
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
echo ========================================
echo Gunakan IP ini di file api_config.dart
echo Contoh: http://192.168.1.119:8000/api
echo ========================================
echo.
pause
