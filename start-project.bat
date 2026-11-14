@echo off
cd /d "%~dp0"

start "" code .
start "Laravel Server" cmd /k "php artisan serve"
start "Vite Server" cmd /k "npm run dev"

timeout /t 4 /nobreak >nul

start "" http://127.0.0.1:8000