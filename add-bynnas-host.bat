@echo off
echo This adds bynnas.test to the Windows hosts file.
echo Right-click this file and choose "Run as administrator".
pause
findstr /C:"bynnas.test" C:\Windows\System32\drivers\etc\hosts >nul
if errorlevel 1 (
    echo 127.0.0.1      bynnas.test>>C:\Windows\System32\drivers\etc\hosts
    echo Added.
) else (
    echo Already present.
)
echo.
echo Website:  http://bynnas.test/
echo Admin:    http://bynnas.test/admin/login
pause
