@echo off
cd /d C:\xampp\htdocs\tcmg
git rm --cached bootstrap/cache/packages.php bootstrap/cache/services.php
echo Done - commit and push to remove them from GitHub.
pause
