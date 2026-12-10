@echo off
cd /d "%~dp0"
start "" "http://127.0.0.1:5009/api.php"
C:\php\php.exe -S 127.0.0.1:5009
pause
