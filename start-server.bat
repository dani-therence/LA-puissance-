@echo off
echo ========================================
echo  Pharmacie Manager - Serveur PHP
echo ========================================
echo.
echo Demarrage du serveur sur http://localhost:8000
echo.
echo Appuyez sur Ctrl+C pour arreter le serveur
echo ========================================
echo.

cd /d "%~dp0"
php -S localhost:8000

pause
