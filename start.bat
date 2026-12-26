@echo off
setlocal
cd /d "%~dp0"
set "PHPBIN="
for %%P in (php.exe) do set "PHPBIN=%%~$PATH:P"
if not defined PHPBIN if exist "C:\OpenServer\modules\php\PHP_8.2\php.exe" set "PHPBIN=C:\OpenServer\modules\php\PHP_8.2\php.exe"
if not defined PHPBIN if exist "C:\OpenServer\modules\php\PHP_8.1\php.exe" set "PHPBIN=C:\OpenServer\modules\php\PHP_8.1\php.exe"
if not defined PHPBIN (
 echo Install PHP 8.1+ and add it to PATH.
 pause
 exit /b 1
)
for %%P in ("%PHPBIN%") do set "EXT=%%~dpPext"
set FLAGS=-n -d "extension_dir=%EXT%" -d extension=mbstring -d extension=openssl -d extension=fileinfo -d extension=pdo_sqlite -d error_reporting=8191
"%PHPBIN%" %FLAGS% setup.php
if errorlevel 1 goto failed
echo Open http://127.0.0.1:8086 in your browser
"%PHPBIN%" %FLAGS% -S 127.0.0.1:8086 -t public public/index.php
:failed
pause
