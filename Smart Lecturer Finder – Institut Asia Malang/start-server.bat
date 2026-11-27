@echo off
title Smart Lecturer Finder - Local Server
cd /d "%~dp0"
set "PHP_BIN="

where php >nul 2>nul && set "PHP_BIN=php"
if "%PHP_BIN%"=="" if exist "C:\xampp\php\php.exe" set "PHP_BIN=C:\xampp\php\php.exe"
if "%PHP_BIN%"=="" if exist "C:\php\php.exe" set "PHP_BIN=C:\php\php.exe"
if "%PHP_BIN%"=="" if exist "%USERPROFILE%\scoop\shims\php.exe" set "PHP_BIN=%USERPROFILE%\scoop\shims\php.exe"
if "%PHP_BIN%"=="" (
  for /d %%D in ("C:\laragon\bin\php\php*") do (
    if exist "%%~fD\php.exe" set "PHP_BIN=%%~fD\php.exe"
  )
)
if "%PHP_BIN%"=="" (
  for /d %%D in ("%LOCALAPPDATA%\Microsoft\WinGet\Packages\PHP*") do (
    for /r "%%~fD" %%F in (php.exe) do set "PHP_BIN=%%~fF"
  )
)

if "%PHP_BIN%"=="" (
  echo PHP tidak ditemukan otomatis.
  echo Pastikan PHP / XAMPP / Laragon sudah terinstal, lalu jalankan:
  echo   "PATH\KE\php.exe" -S 127.0.0.1:8000
  pause
  exit /b 1
)

echo Menggunakan PHP: "%PHP_BIN%"
echo Smart Lecturer Finder berjalan di http://127.0.0.1:8000/
echo Jangan tutup jendela ini selama website digunakan.
start "" "http://127.0.0.1:8000/"
"%PHP_BIN%" -S 127.0.0.1:8000 -t "%~dp0"
pause
