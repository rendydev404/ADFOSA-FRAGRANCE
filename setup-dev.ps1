# Setup Laravel Development Environment
Write-Host "Setting up Laravel Development Environment..." -ForegroundColor Green

# Clear cache
Write-Host "Clearing cache..." -ForegroundColor Yellow
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Start Vite
Write-Host "Starting Vite..." -ForegroundColor Cyan
Start-Process powershell -ArgumentList "-NoExit", "-Command", "npm run dev"

# Start Laravel
Write-Host "Starting Laravel server..." -ForegroundColor Green
php artisan serve 