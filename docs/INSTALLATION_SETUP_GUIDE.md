# Installation and Setup Guide - Admin Panel System

## 📋 Table of Contents

1. [System Requirements](#system-requirements)
2. [Pre-Installation Checklist](#pre-installation-checklist)
3. [Installation Steps](#installation-steps)
4. [Database Setup](#database-setup)
5. [Environment Configuration](#environment-configuration)
6. [Web Server Configuration](#web-server-configuration)
7. [SSL Certificate Setup](#ssl-certificate-setup)
8. [Performance Optimization](#performance-optimization)
9. [Security Configuration](#security-configuration)
10. [Backup Setup](#backup-setup)
11. [Monitoring Setup](#monitoring-setup)
12. [Troubleshooting](#troubleshooting)

---

## 1. System Requirements {#system-requirements}

### Minimum Requirements
- **PHP**: 8.1 or higher
- **MySQL**: 8.0 or higher (or MariaDB 10.3+)
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **Memory**: 512MB RAM minimum, 2GB recommended
- **Storage**: 1GB free space minimum, 5GB recommended
- **SSL Certificate**: Required for production

### PHP Extensions Required
```bash
# Required PHP extensions
php-cli
php-fpm
php-mysql
php-mbstring
php-xml
php-curl
php-zip
php-gd
php-intl
php-bcmath
php-json
php-tokenizer
php-fileinfo
php-openssl
```

### Software Dependencies
- **Composer**: 2.0 or higher
- **Node.js**: 16.0 or higher (for asset compilation)
- **NPM**: 8.0 or higher
- **Redis**: 6.0+ (recommended for caching)

---

## 2. Pre-Installation Checklist {#pre-installation-checklist}

### ✅ Server Preparation
- [ ] Server meets minimum requirements
- [ ] PHP and required extensions installed
- [ ] MySQL/MariaDB server running
- [ ] Web server (Apache/Nginx) configured
- [ ] SSL certificate obtained
- [ ] Domain/subdomain configured
- [ ] Firewall rules configured

### ✅ Access Requirements
- [ ] SSH access to server
- [ ] Database admin credentials
- [ ] Domain DNS configured
- [ ] Email server configured (for notifications)

### ✅ Security Preparation
- [ ] Server hardened and updated
- [ ] Non-root user created for application
- [ ] Proper file permissions set
- [ ] Backup strategy planned

---

## 3. Installation Steps {#installation-steps}

### Step 1: Download and Extract Files

```bash
# Navigate to web root
cd /var/www/html

# Clone or extract the application
git clone https://github.com/yourrepo/used-auto-parts-store.git
cd used-auto-parts-store

# Or extract from zip
unzip used-auto-parts-store.zip
cd used-auto-parts-store
```

### Step 2: Install PHP Dependencies

```bash
# Install Composer dependencies
composer install --optimize-autoloader --no-dev

# For development environment
composer install
```

### Step 3: Install Node.js Dependencies

```bash
# Install NPM dependencies
npm install

# Build assets for production
npm run build

# For development
npm run dev
```

### Step 4: Set File Permissions

```bash
# Set proper ownership
sudo chown -R www-data:www-data /var/www/html/used-auto-parts-store

# Set directory permissions
sudo find /var/www/html/used-auto-parts-store -type d -exec chmod 755 {} \;

# Set file permissions
sudo find /var/www/html/used-auto-parts-store -type f -exec chmod 644 {} \;

# Set storage and cache permissions
sudo chmod -R 775 storage bootstrap/cache
```

---

## 4. Database Setup {#database-setup}

### Step 1: Create Database

```sql
-- Connect to MySQL as root
mysql -u root -p

-- Create database
CREATE DATABASE used_auto_parts_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Create database user
CREATE USER 'autoparts_user'@'localhost' IDENTIFIED BY 'strong_password_here';

-- Grant privileges
GRANT ALL PRIVILEGES ON used_auto_parts_store.* TO 'autoparts_user'@'localhost';

-- Flush privileges
FLUSH PRIVILEGES;

-- Exit MySQL
EXIT;
```

### Step 2: Configure Database Connection

```bash
# Copy environment file
cp .env.example .env

# Edit environment file
nano .env
```

Update database configuration in `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=used_auto_parts_store
DB_USERNAME=autoparts_user
DB_PASSWORD=strong_password_here
```

### Step 3: Run Migrations and Seeders

```bash
# Generate application key
php artisan key:generate

# Run database migrations
php artisan migrate

# Run seeders (optional - for initial data)
php artisan db:seed

# Or run specific seeders
php artisan db:seed --class=SettingSeeder
php artisan db:seed --class=PaymentMethodSeeder
php artisan db:seed --class=ShippingMethodSeeder
```

---

## 5. Environment Configuration {#environment-configuration}

### Complete .env Configuration

```env
# Application
APP_NAME="Used Auto Parts Store"
APP_ENV=production
APP_KEY=base64:generated_key_here
APP_DEBUG=false
APP_URL=https://yourstore.com

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=used_auto_parts_store
DB_USERNAME=autoparts_user
DB_PASSWORD=strong_password_here

# Cache
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

# Redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Mail
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourstore.com
MAIL_FROM_NAME="${APP_NAME}"

# File Storage
FILESYSTEM_DISK=local

# Logging
LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

# Security
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

# Performance
CACHE_PREFIX=autoparts_
SESSION_COOKIE=autoparts_session
```

### Additional Configuration Files

#### config/app.php
```php
'timezone' => 'America/New_York', // Set your timezone
'locale' => 'en',
'fallback_locale' => 'en',
```

#### config/database.php
```php
'mysql' => [
    'driver' => 'mysql',
    'host' => env('DB_HOST', '127.0.0.1'),
    'port' => env('DB_PORT', '3306'),
    'database' => env('DB_DATABASE', 'forge'),
    'username' => env('DB_USERNAME', 'forge'),
    'password' => env('DB_PASSWORD', ''),
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'options' => [
        PDO::ATTR_STRINGIFY_FETCHES => false,
        PDO::ATTR_EMULATE_PREPARES => false,
    ],
],
```

---

## 6. Web Server Configuration {#web-server-configuration}

### Apache Configuration

Create virtual host file: `/etc/apache2/sites-available/autoparts.conf`

```apache
<VirtualHost *:80>
    ServerName yourstore.com
    ServerAlias www.yourstore.com
    DocumentRoot /var/www/html/used-auto-parts-store/public
    
    # Redirect HTTP to HTTPS
    RewriteEngine On
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
</VirtualHost>

<VirtualHost *:443>
    ServerName yourstore.com
    ServerAlias www.yourstore.com
    DocumentRoot /var/www/html/used-auto-parts-store/public
    
    # SSL Configuration
    SSLEngine on
    SSLCertificateFile /path/to/certificate.crt
    SSLCertificateKeyFile /path/to/private.key
    SSLCertificateChainFile /path/to/ca_bundle.crt
    
    # Security Headers
    Header always set X-Content-Type-Options nosniff
    Header always set X-Frame-Options DENY
    Header always set X-XSS-Protection "1; mode=block"
    Header always set Strict-Transport-Security "max-age=63072000; includeSubDomains; preload"
    Header always set Referrer-Policy "strict-origin-when-cross-origin"
    
    # Laravel Configuration
    <Directory /var/www/html/used-auto-parts-store/public>
        AllowOverride All
        Require all granted
    </Directory>
    
    # Error and Access Logs
    ErrorLog ${APACHE_LOG_DIR}/autoparts_error.log
    CustomLog ${APACHE_LOG_DIR}/autoparts_access.log combined
</VirtualHost>
```

Enable the site:
```bash
sudo a2ensite autoparts.conf
sudo a2enmod rewrite ssl headers
sudo systemctl reload apache2
```

### Nginx Configuration

Create configuration file: `/etc/nginx/sites-available/autoparts`

```nginx
# HTTP to HTTPS redirect
server {
    listen 80;
    server_name yourstore.com www.yourstore.com;
    return 301 https://$server_name$request_uri;
}

# HTTPS server
server {
    listen 443 ssl http2;
    server_name yourstore.com www.yourstore.com;
    root /var/www/html/used-auto-parts-store/public;
    index index.php index.html;

    # SSL Configuration
    ssl_certificate /path/to/certificate.crt;
    ssl_certificate_key /path/to/private.key;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers ECDHE-RSA-AES256-GCM-SHA512:DHE-RSA-AES256-GCM-SHA512:ECDHE-RSA-AES256-GCM-SHA384:DHE-RSA-AES256-GCM-SHA384;
    ssl_prefer_server_ciphers off;

    # Security Headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;
    add_header Content-Security-Policy "default-src 'self' http: https: data: blob: 'unsafe-inline'" always;
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;

    # Laravel Configuration
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Security
    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Asset Caching
    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }

    # Logs
    access_log /var/log/nginx/autoparts_access.log;
    error_log /var/log/nginx/autoparts_error.log;
}
```

Enable the site:
```bash
sudo ln -s /etc/nginx/sites-available/autoparts /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

---

## 7. SSL Certificate Setup {#ssl-certificate-setup}

### Using Let's Encrypt (Recommended)

```bash
# Install Certbot
sudo apt update
sudo apt install certbot python3-certbot-apache

# For Apache
sudo certbot --apache -d yourstore.com -d www.yourstore.com

# For Nginx
sudo apt install python3-certbot-nginx
sudo certbot --nginx -d yourstore.com -d www.yourstore.com

# Auto-renewal setup
sudo crontab -e
# Add this line:
0 12 * * * /usr/bin/certbot renew --quiet
```

### Using Commercial SSL Certificate

1. Generate CSR (Certificate Signing Request)
2. Purchase SSL certificate from CA
3. Install certificate files on server
4. Update web server configuration

---

## 8. Performance Optimization {#performance-optimization}

### PHP Optimization

#### php.ini Configuration
```ini
# Performance Settings
memory_limit = 256M
max_execution_time = 300
max_input_time = 300
post_max_size = 50M
upload_max_filesize = 50M

# OPcache Settings
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=4000
opcache.revalidate_freq=2
opcache.fast_shutdown=1
```

### Laravel Optimization

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev

# Clear all caches (if needed)
php artisan optimize:clear
```

### Database Optimization

```sql
-- Add indexes for better performance
ALTER TABLE orders ADD INDEX idx_status (status);
ALTER TABLE orders ADD INDEX idx_created_at (created_at);
ALTER TABLE orders ADD INDEX idx_user_id (user_id);
ALTER TABLE order_items ADD INDEX idx_product_id (product_id);
ALTER TABLE products ADD INDEX idx_category_brand (category_id, brand_id);
ALTER TABLE activity_logs ADD INDEX idx_user_action (user_id, action);
```

### Redis Setup (Recommended)

```bash
# Install Redis
sudo apt install redis-server

# Configure Redis
sudo nano /etc/redis/redis.conf

# Key settings:
maxmemory 256mb
maxmemory-policy allkeys-lru
save 900 1
save 300 10
save 60 10000

# Start Redis
sudo systemctl enable redis-server
sudo systemctl start redis-server
```

---

## 9. Security Configuration {#security-configuration}

### Firewall Setup

```bash
# UFW (Ubuntu Firewall)
sudo ufw enable
sudo ufw allow ssh
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw deny 3306/tcp  # Block direct MySQL access
```

### File Permissions Security

```bash
# Secure sensitive files
chmod 600 .env
chmod -R 755 storage
chmod -R 755 bootstrap/cache

# Prevent access to sensitive directories
echo "Deny from all" > storage/.htaccess
echo "Deny from all" > bootstrap/cache/.htaccess
```

### Additional Security Measures

```bash
# Install fail2ban
sudo apt install fail2ban

# Configure fail2ban for SSH and web attacks
sudo cp /etc/fail2ban/jail.conf /etc/fail2ban/jail.local
sudo nano /etc/fail2ban/jail.local

# Add Laravel-specific jail
[laravel]
enabled = true
port = http,https
filter = laravel
logpath = /var/www/html/used-auto-parts-store/storage/logs/laravel.log
maxretry = 3
bantime = 3600
```

---

## 10. Backup Setup {#backup-setup}

### Database Backup Script

Create `/home/backup/db_backup.sh`:
```bash
#!/bin/bash
BACKUP_DIR="/home/backup/database"
DB_NAME="used_auto_parts_store"
DB_USER="autoparts_user"
DB_PASS="strong_password_here"
DATE=$(date +%Y%m%d_%H%M%S)

# Create backup directory
mkdir -p $BACKUP_DIR

# Create database backup
mysqldump -u$DB_USER -p$DB_PASS $DB_NAME > $BACKUP_DIR/db_backup_$DATE.sql

# Compress backup
gzip $BACKUP_DIR/db_backup_$DATE.sql

# Remove backups older than 7 days
find $BACKUP_DIR -name "*.sql.gz" -mtime +7 -delete

echo "Database backup completed: db_backup_$DATE.sql.gz"
```

### File Backup Script

Create `/home/backup/file_backup.sh`:
```bash
#!/bin/bash
BACKUP_DIR="/home/backup/files"
APP_DIR="/var/www/html/used-auto-parts-store"
DATE=$(date +%Y%m%d_%H%M%S)

# Create backup directory
mkdir -p $BACKUP_DIR

# Backup important files
tar -czf $BACKUP_DIR/files_backup_$DATE.tar.gz \
    --exclude='node_modules' \
    --exclude='vendor' \
    --exclude='storage/logs' \
    --exclude='storage/framework/cache' \
    --exclude='storage/framework/sessions' \
    --exclude='storage/framework/views' \
    $APP_DIR

# Remove backups older than 7 days
find $BACKUP_DIR -name "*.tar.gz" -mtime +7 -delete

echo "File backup completed: files_backup_$DATE.tar.gz"
```

### Automated Backup Schedule

```bash
# Add to crontab
sudo crontab -e

# Daily database backup at 2 AM
0 2 * * * /home/backup/db_backup.sh

# Weekly file backup on Sunday at 3 AM
0 3 * * 0 /home/backup/file_backup.sh
```

---

## 11. Monitoring Setup {#monitoring-setup}

### Log Monitoring

```bash
# Install logrotate for Laravel logs
sudo nano /etc/logrotate.d/laravel

/var/www/html/used-auto-parts-store/storage/logs/*.log {
    daily
    missingok
    rotate 52
    compress
    delaycompress
    notifempty
    create 644 www-data www-data
}
```

### System Monitoring Script

Create `/home/monitor/system_check.sh`:
```bash
#!/bin/bash
LOG_FILE="/var/log/system_monitor.log"
DATE=$(date '+%Y-%m-%d %H:%M:%S')

# Check disk space
DISK_USAGE=$(df -h / | awk 'NR==2 {print $5}' | sed 's/%//')
if [ $DISK_USAGE -gt 80 ]; then
    echo "$DATE - WARNING: Disk usage is ${DISK_USAGE}%" >> $LOG_FILE
fi

# Check memory usage
MEM_USAGE=$(free | grep Mem | awk '{printf("%.0f", $3/$2 * 100.0)}')
if [ $MEM_USAGE -gt 80 ]; then
    echo "$DATE - WARNING: Memory usage is ${MEM_USAGE}%" >> $LOG_FILE
fi

# Check if services are running
if ! systemctl is-active --quiet apache2; then
    echo "$DATE - ERROR: Apache is not running" >> $LOG_FILE
fi

if ! systemctl is-active --quiet mysql; then
    echo "$DATE - ERROR: MySQL is not running" >> $LOG_FILE
fi
```

---

## 12. Troubleshooting {#troubleshooting}

### Common Issues and Solutions

#### 1. Permission Errors
```bash
# Fix Laravel permissions
sudo chown -R www-data:www-data /var/www/html/used-auto-parts-store
sudo chmod -R 755 /var/www/html/used-auto-parts-store
sudo chmod -R 775 storage bootstrap/cache
```

#### 2. Database Connection Issues
```bash
# Test database connection
php artisan tinker
DB::connection()->getPdo();

# Check MySQL service
sudo systemctl status mysql
sudo systemctl restart mysql
```

#### 3. Cache Issues
```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

#### 4. File Upload Issues
```bash
# Check PHP upload settings
php -i | grep upload

# Increase limits in php.ini
upload_max_filesize = 50M
post_max_size = 50M
max_file_uploads = 20
```

#### 5. SSL Certificate Issues
```bash
# Test SSL certificate
openssl s_client -connect yourstore.com:443 -servername yourstore.com

# Renew Let's Encrypt certificate
sudo certbot renew --dry-run
```

### Log Files Locations

- **Laravel Logs**: `/var/www/html/used-auto-parts-store/storage/logs/laravel.log`
- **Apache Logs**: `/var/log/apache2/autoparts_error.log`
- **Nginx Logs**: `/var/log/nginx/autoparts_error.log`
- **MySQL Logs**: `/var/log/mysql/error.log`
- **PHP-FPM Logs**: `/var/log/php8.1-fpm.log`

### Performance Debugging

```bash
# Enable query logging
php artisan tinker
DB::enableQueryLog();
// Run your operations
DB::getQueryLog();

# Monitor slow queries
sudo nano /etc/mysql/mysql.conf.d/mysqld.cnf
# Add:
slow_query_log = 1
slow_query_log_file = /var/log/mysql/slow.log
long_query_time = 2
```

---

## 🎉 Post-Installation Checklist

### ✅ Verification Steps
- [ ] Website loads correctly (HTTP redirects to HTTPS)
- [ ] Admin panel accessible at `/admin/login`
- [ ] Database migrations completed successfully
- [ ] Email notifications working
- [ ] File uploads working
- [ ] SSL certificate valid and auto-renewing
- [ ] Backups configured and tested
- [ ] Monitoring scripts active
- [ ] Security headers present
- [ ] Performance optimizations applied

### ✅ Admin Account Setup
- [ ] Create initial admin user
- [ ] Configure admin roles and permissions
- [ ] Set up basic site settings
- [ ] Configure payment and shipping methods
- [ ] Test order workflow
- [ ] Verify reporting functionality

### ✅ Go-Live Preparation
- [ ] DNS propagated correctly
- [ ] All tests passing
- [ ] Performance benchmarks met
- [ ] Security audit completed
- [ ] Documentation updated
- [ ] Team training completed

---

**Installation Guide Version**: 1.0  
**Last Updated**: 2025-07-20  
**Prepared by**: Development Team

For technical support during installation, contact: support@yourstore.com