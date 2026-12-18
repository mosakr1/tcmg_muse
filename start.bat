@echo off
rem TCMG launcher (Windows). Needs PHP 8.3+ (XAMPP / Laragon) and the database imported from database\sql\schema.sql
cd /d "%~dp0"
set "PHPEXE="
where php >nul 2>nul && set "PHPEXE=php"
if not defined PHPEXE if exist "C:\xampp\php\php.exe" set "PHPEXE=C:\xampp\php\php.exe"
if not defined PHPEXE if exist "D:\xampp\php\php.exe" set "PHPEXE=D:\xampp\php\php.exe"
if not defined PHPEXE for /d %%D in (C:\laragon\bin\php\php-*) do if exist "%%D\php.exe" set "PHPEXE=%%D\php.exe"
if not defined PHPEXE (
  echo PHP was not found. Install XAMPP or Laragon, or add PHP to PATH.
  pause
  exit /b 1
)
if not exist .env (
  copy .env.example .env >nul
  "%PHPEXE%" artisan key:generate --force
  echo.
  echo Created .env. If your MySQL has a password, open .env in Notepad and set DB_PASSWORD, then run start.bat again.
  echo For XAMPP the defaults ^(root, no password^) already work: just run start.bat again.
  pause
  exit /b 0
)
"%PHPEXE%" artisan migrate --force
if errorlevel 1 (
  echo Database error. Start MySQL in XAMPP, import database\sql\schema.sql, and check DB_* values in .env
  pause
  exit /b 1
)
"%PHPEXE%" artisan db:seed --force >nul 2>nul
"%PHPEXE%" artisan storage:link >nul 2>nul
"%PHPEXE%" artisan tcmg:create-admin --if-none
set "PORT=8000"
if not "%~1"=="" set "PORT=%~1"
echo.
echo Open http://127.0.0.1:%PORT% in your browser. Press Ctrl+C to stop.
"%PHPEXE%" artisan serve --host=127.0.0.1 --port=%PORT%
if errorlevel 1 (
  echo.
  echo Port %PORT% is not available. On Windows the ports 8000-8003 are sometimes reserved by Hyper-V,
  echo so the server is moved to port 9090.
  echo Open http://127.0.0.1:9090 in your browser. Press Ctrl+C to stop.
  "%PHPEXE%" artisan serve --host=127.0.0.1 --port=9090
)
pause
