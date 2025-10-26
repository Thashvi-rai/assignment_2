@echo off
REM Helper to initialize a git repo and push to GitHub from Windows cmd.exe
REM Usage: double-click or run from cmd in the project folder.

echo This will initialize git, create branch 'main', and push to your GitHub repo.
set /p REMOTE=Enter Git remote URL (https://github.com/USER/REPO.git): 

REM Ensure git is available
git --version >nul 2>&1
if errorlevel 1 (
    echo Git not found in PATH. Install Git for Windows and try again.
    echo Download: https://git-scm.com/download/win
    pause
    exit /b 1
)

git init
git add .
git commit -m "Prepare for Render deployment" 2>nul || echo No changes to commit.
git branch -M main
git remote add origin %REMOTE% 2>nul || (
    echo Failed to add remote. It may already exist. Attempting to set remote URL...
    git remote set-url origin %REMOTE%
)
git push -u origin main
echo Done. If authentication is required, enter your GitHub credentials or use a PAT (recommended).
