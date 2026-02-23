@echo off 
cd /d C:\inetpub\wwwroot\Projects\UAT\fit_express_uat 
C:\php-8.1.23-Win32-vs16-x64\php.exe artisan schedule:run >> storage\logs\scheduler.log 2>&1 
