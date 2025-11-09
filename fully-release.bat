@echo off

echo ===================================
echo ====== Deploying Application ======
echo ===================================
ssh -t SERVER "cd /var/www/html/PROJECT && ./deploy.sh -f"
