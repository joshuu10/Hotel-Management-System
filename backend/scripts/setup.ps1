# Hotel Management System - Backend Setup (PowerShell)
Set-Location $PSScriptRoot\..

if (-not (Test-Path .env)) {
    Copy-Item .env.example .env
    Write-Host "Created .env from .env.example. Please set DB_DATABASE, DB_USERNAME, DB_PASSWORD."
}
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
Write-Host "Backend setup complete. Run: php artisan serve"
