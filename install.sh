#!/bin/bash

# Ensure script is run as root
if [ "$EUID" -ne 0 ]; then
  echo "Please run as root (sudo ./install.sh)"
  exit 1
fi

echo "============================================="
echo " Installing Real-Time Productivity Tracker   "
echo "============================================="

# 1. Install System Dependencies
echo "Installing prerequisites (Apache/PHP/Python/MySQL)..."
apt update
apt install -y apache2 php php-mysql mariadb-server python3 python3-pip python3-pymysql

# 2. Set up Web Dashboard
echo "Setting up the web dashboard..."
WEB_DIR="/var/www/html/productivity"
mkdir -p $WEB_DIR
cp -r dashboard/* $WEB_DIR/
cp config.ini $WEB_DIR/config.ini
chown -R www-data:www-data $WEB_DIR

# 3. Set up Python Daemon
echo "Setting up background monitor daemon..."
mkdir -p /usr/local/bin/productivity-tracker
cp backend/url_monitor.py /usr/local/bin/productivity-tracker/
cp config.ini /usr/local/bin/productivity-tracker/config.ini
chmod +x /usr/local/bin/productivity-tracker/url_monitor.py

# 4. Set up MySQL Database
echo "Configuring database..."
# Simple auto-setup using the sql file provided in repo
mysql -e "CREATE DATABASE IF NOT EXISTS productivity_tracker;"
mysql productivity_tracker < database.sql

# 5. Configure Systemd Service
echo "Configuring systemd service..."
cp systemd/url-monitor.service /etc/systemd/system/
systemctl daemon-reload
systemctl enable url-monitor.service
systemctl start url-monitor.service

sudo cp /usr/local/bin/productivity-tracker/url_monitor.py /usr/local/bin/url_monitor.py
# Also make sure the config file is in the same directory if your script looks for it relatively
sudo cp /usr/local/bin/productivity-tracker/config.ini /usr/local/bin/config.ini

echo "============================================="
echo " Installation Complete! "
echo " Dashboard: http://localhost/productivity"
echo "============================================="
