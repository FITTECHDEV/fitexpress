@echo off
REM ============================================================
REM  FIT Express Production - Laravel Scheduler
REM  D9
REM ============================================================

SET PHP_EXE=C:\php-8.1.23-Win32-vs16-x64\php.exe
SET PROJECT_DIR=C:\inetpub\wwwroot\Projects\Production\fit_express
SET LOG_FILE=%PROJECT_DIR%\storage\logs\scheduler.log

cd /d %PROJECT_DIR%

echo [%DATE% %TIME%] Running schedule:run >> %LOG_FILE% 2>&1
%PHP_EXE% artisan schedule:run --no-interaction >> %LOG_FILE% 2>&1
echo [%DATE% %TIME%] Done (exit code: %ERRORLEVEL%) >> %LOG_FILE% 2>&1
echo. >> %LOG_FILE%