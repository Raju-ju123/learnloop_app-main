@echo off
title LearnLoop Server
set PATH=D:\apk\laragon\bin\php\php-8.3.30-Win32-vs16-x64;%PATH%
cd /d "d:\projek web dan sistem\learnloop_app"
start http://127.0.0.1:8000
php artisan serve
pause