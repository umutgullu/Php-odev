@echo off
chcp 65001 >nul
cd /d "%~dp0"
echo PHP ve SQLite kontrol ediliyor...
php -m | findstr /i "pdo_sqlite" >nul
if errorlevel 1 (
  echo.
  echo HATA: PDO SQLite surucusu etkin degil.
  echo PHP kurulumunuzdaki php.ini dosyasinda extension=pdo_sqlite satirini etkinlestirin.
  echo Kontrol icin: php --ini ve php -m
  echo.
  pause
  exit /b 1
)
echo Sunucu baslatiliyor: http://localhost:8000
echo Durdurmak icin Ctrl+C tuslarina basin.
php -S localhost:8000
pause
