@echo off
echo Starting Laravel Development Environment...
echo.

echo Clearing cache...
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

echo.
echo Starting Vite in background...
start /B npm run dev

echo.
echo Starting Laravel server...
echo.
echo Ready! Open http://localhost:8000
echo.
php artisan serve 


@REM .\dev.bat