@echo off 
cd /d C:\inetpub\wwwroot\Projects\UAT\fit_express_uat 
C:\php-8.1.23-Win32-vs16-x64\php.exe artisan queue:work database --queue=dukqa-uploads --tries=3 --sleep=3 --timeout=300 --max-time=3600 >> storage\logs\queue-worker.log 2>&1 
