# Hotel Management System - Frontend Setup (PowerShell)
Set-Location $PSScriptRoot\..

if (-not (Test-Path .env)) {
    Copy-Item .env.example .env
}
npm install
Write-Host "Frontend setup complete. Run: npm run dev"
