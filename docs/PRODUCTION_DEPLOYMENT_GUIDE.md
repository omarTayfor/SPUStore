# Production Deployment Guide - Admin Panel System

## 📋 Pre-Deployment Checklist

### ✅ System Requirements Verification
- [ ] Server meets minimum requirements (PHP 8.1+, MySQL 8.0+)
- [ ] SSL certificate installed and configured
- [ ] Domain DNS properly configured
- [ ] Backup systems in place
- [ ] Monitoring tools configured
- [ ] Security hardening completed

### ✅ Code Preparation
- [ ] All tests passing (Unit, Feature, Browser, Integration)
- [ ] Code reviewed and approved
- [ ] Security audit completed
- [ ] Performance optimization applied
- [ ] Documentation updated
- [ ] Environment configuration prepared

---

## 🚀 Deployment Steps

### Step 1: Final Code Preparation

```bash
# Ensure all dependencies are production-ready
composer install --optimize-autoloader --no-dev

# Build production assets
npm run build

# Clear development caches
php artisan optimize:clear

# Generate production caches
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Step 2: Database Migration

```bash
# Backup current database (if updating existing system)
mysqldump -u username -p database_name > backup_$(date +%Y%m%d_%H%M%S).sql

# Run migrations
php artisan migrate --force

# Run seeders (only for fresh installation)
php artisan db:seed --class=SettingSeeder
php artisan db:seed --class=PaymentMethodSeeder
php artisan db:seed --class=ShippingMethodSeeder
```

### Step 3: Environment Configuration

```bash
# Copy production environment file
cp .env.production .env

# Generate application key
php artisan key:generate

# Set proper file permissions
chmod 600 .env
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Step 4: Web Server Configuration

#### Apache Virtual Host (Production)
```apache
<VirtualHost *:443>
    ServerName yourstore.com
    DocumentRoot /var/www/html/used-auto-parts-store/public
    
    # SSL Configuration
    SSLEngine on
    SSLCertificateFile /path/to/certificate.crt
    SSLCertificateKeyFile /path/to/private.key
    
    # Security Headers
    Header always set Strict-Transport-Security "max-age=63072000; includeSubDomains; preload"
    Header always set X-Content-Type-Options nosniff
    Header always set X-Frame-Options DENY
    Header always set X-XSS-Protection "1; mode=block"
    Header always set Referrer-Policy "strict-origin-when-cross-origin"
    
    # Performance
    <IfModule mod_expires.c>
        ExpiresActive On
        ExpiresByType text/css "access plus 1 year"
        ExpiresByType application/javascript "access plus 1 year"
        ExpiresByType image/png "access plus 1 year"
        ExpiresByType image/jpg "access plus 1 year"
        ExpiresByType image/jpeg "access plus 1 year"
        ExpiresByType image/gif "access plus 1 year"
        ExpiresByType image/ico "access plus 1 year"
        ExpiresByType image/svg+xml "access plus 1 year"
    </IfModule>
    
    <Directory /var/www/html/used-auto-parts-store/public>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/autoparts_error.log
    CustomLog ${APACHE_LOG_DIR}/autoparts_access.log combined
</VirtualHost>
```

### Step 5: Security Configuration

```bash
# Set up firewall rules
ufw allow 22/tcp
ufw allow 80/tcp
ufw allow 443/tcp
ufw deny 3306/tcp
ufw enable

# Configure fail2ban
systemctl enable fail2ban
systemctl start fail2ban

# Set secure file permissions
find /var/www/html/used-auto-parts-store -type f -exec chmod 644 {} \;
find /var/www/html/used-auto-parts-store -type d -exec chmod 755 {} \;
chmod -R 775 storage bootstrap/cache
```

---

## 🔧 Production Environment Configuration

### .env.production Template

```env
# Application
APP_NAME="Used Auto Parts Store"
APP_ENV=production
APP_KEY=base64:your_generated_key_here
APP_DEBUG=false
APP_URL=https://yourstore.com

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=used_auto_parts_store
DB_USERNAME=autoparts_user
DB_PASSWORD=your_secure_password_here

# Cache & Sessions
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

# Redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=your_redis_password
REDIS_PORT=6379

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.yourprovider.com
MAIL_PORT=587
MAIL_USERNAME=your_email@yourstore.com
MAIL_PASSWORD=your_email_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourstore.com
MAIL_FROM_NAME="${APP_NAME}"

# File Storage
FILESYSTEM_DISK=local

# Logging
LOG_CHANNEL=daily
LOG_LEVEL=error
LOG_DAYS=14

# Security
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=strict

# Performance
CACHE_PREFIX=autoparts_prod_
QUEUE_FAILED_DRIVER=database

# Monitoring
SENTRY_LARAVEL_DSN=your_sentry_dsn_here
```

---

## 📊 Performance Optimization

### Database Optimization

```sql
-- Production database optimizations
SET GLOBAL innodb_buffer_pool_size = 1073741824; -- 1GB
SET GLOBAL query_cache_size = 268435456; -- 256MB
SET GLOBAL query_cache_type = ON;

-- Add production indexes
ALTER TABLE orders ADD INDEX idx_status_created (status, created_at);
ALTER TABLE orders ADD INDEX idx_user_status (user_id, status);
ALTER TABLE order_items ADD INDEX idx_order_product (order_id, product_id);
ALTER TABLE products ADD INDEX idx_active_stock (is_active, stock_quantity);
ALTER TABLE activity_logs ADD INDEX idx_user_created (user_id, created_at);
ALTER TABLE coupons ADD INDEX idx_active_dates (is_active, starts_at, expires_at);
```

### PHP Production Configuration

```ini
# php.ini production settings
display_errors = Off
log_errors = On
error_log = /var/log/php_errors.log

# Performance
memory_limit = 512M
max_execution_time = 300
max_input_time = 300

# OPcache
opcache.enable=1
opcache.memory_consumption=256
opcache.interned_strings_buffer=16
opcache.max_accelerated_files=10000
opcache.revalidate_freq=0
opcache.validate_timestamps=0
opcache.fast_shutdown=1

# Security
expose_php = Off
allow_url_fopen = Off
allow_url_include = Off
```

### Redis Configuration

```conf
# redis.conf production settings
maxmemory 512mb
maxmemory-policy allkeys-lru
save 900 1
save 300 10
save 60 10000
tcp-keepalive 300
timeout 0
```

---

## 🔐 Security Hardening

### SSL/TLS Configuration

```bash
# Generate strong DH parameters
openssl dhparam -out /etc/ssl/certs/dhparam.pem 2048

# Test SSL configuration
curl -I https://yourstore.com
openssl s_client -connect yourstore.com:443 -servername yourstore.com
```

### Security Headers Verification

```bash
# Test security headers
curl -I https://yourstore.com | grep -E "(Strict-Transport-Security|X-Content-Type-Options|X-Frame-Options|X-XSS-Protection)"
```

### Application Security

```bash
# Set up Laravel security features
php artisan config:cache

# Verify CSRF protection
grep -r "csrf" resources/views/admin/

# Check for XSS protection
grep -r "escape\|e(" resources/views/
```

---

## 📈 Monitoring and Logging

### Log Rotation Setup

```bash
# Create logrotate configuration
cat > /etc/logrotate.d/laravel << EOF
/var/www/html/used-auto-parts-store/storage/logs/*.log {
    daily
    missingok
    rotate 30
    compress
    delaycompress
    notifempty
    create 644 www-data www-data
    postrotate
        systemctl reload php8.1-fpm
    endscript
}
EOF
```

### System Monitoring Script

```bash
#!/bin/bash
# /usr/local/bin/system-monitor.sh

LOG_FILE="/var/log/system-monitor.log"
DATE=$(date '+%Y-%m-%d %H:%M:%S')
ALERT_EMAIL="admin@yourstore.com"

# Check disk space
DISK_USAGE=$(df -h / | awk 'NR==2 {print $5}' | sed 's/%//')
if [ $DISK_USAGE -gt 85 ]; then
    echo "$DATE - CRITICAL: Disk usage is ${DISK_USAGE}%" >> $LOG_FILE
    echo "Disk usage critical: ${DISK_USAGE}%" | mail -s "Server Alert" $ALERT_EMAIL
fi

# Check memory usage
MEM_USAGE=$(free | grep Mem | awk '{printf("%.0f", $3/$2 * 100.0)}')
if [ $MEM_USAGE -gt 90 ]; then
    echo "$DATE - WARNING: Memory usage is ${MEM_USAGE}%" >> $LOG_FILE
fi

# Check database connection
if ! mysqladmin ping -h localhost --silent; then
    echo "$DATE - ERROR: MySQL is not responding" >> $LOG_FILE
    echo "MySQL connection failed" | mail -s "Database Alert" $ALERT_EMAIL
fi

# Check web server
if ! curl -f -s https://yourstore.com > /dev/null; then
    echo "$DATE - ERROR: Website is not responding" >> $LOG_FILE
    echo "Website is down" | mail -s "Website Alert" $ALERT_EMAIL
fi
```

### Application Health Check

```php
<?php
// routes/web.php - Add health check endpoint
Route::get('/health', function () {
    $checks = [
        'database' => DB::connection()->getPdo() ? 'OK' : 'FAIL',
        'cache' => Cache::store()->getStore() ? 'OK' : 'FAIL',
        'storage' => is_writable(storage_path()) ? 'OK' : 'FAIL',
    ];
    
    $status = in_array('FAIL', $checks) ? 503 : 200;
    
    return response()->json([
        'status' => $status === 200 ? 'healthy' : 'unhealthy',
        'checks' => $checks,
        'timestamp' => now()->toISOString()
    ], $status);
});
```

---

## 💾 Backup and Recovery

### Automated Backup Script

```bash
#!/bin/bash
# /usr/local/bin/backup-system.sh

BACKUP_DIR="/backup/autoparts"
APP_DIR="/var/www/html/used-auto-parts-store"
DB_NAME="used_auto_parts_store"
DB_USER="autoparts_user"
DB_PASS="your_password"
DATE=$(date +%Y%m%d_%H%M%S)
RETENTION_DAYS=30

# Create backup directory
mkdir -p $BACKUP_DIR/{database,files}

# Database backup
mysqldump -u$DB_USER -p$DB_PASS $DB_NAME | gzip > $BACKUP_DIR/database/db_$DATE.sql.gz

# Files backup
tar -czf $BACKUP_DIR/files/files_$DATE.tar.gz \
    --exclude='node_modules' \
    --exclude='vendor' \
    --exclude='storage/logs' \
    --exclude='storage/framework/cache' \
    --exclude='storage/framework/sessions' \
    --exclude='storage/framework/views' \
    $APP_DIR

# Clean old backups
find $BACKUP_DIR -name "*.gz" -mtime +$RETENTION_DAYS -delete
find $BACKUP_DIR -name "*.tar.gz" -mtime +$RETENTION_DAYS -delete

# Log backup completion
echo "$(date): Backup completed successfully" >> /var/log/backup.log
```

### Recovery Procedures

```bash
# Database recovery
gunzip -c /backup/autoparts/database/db_YYYYMMDD_HHMMSS.sql.gz | mysql -u username -p database_name

# Files recovery
tar -xzf /backup/autoparts/files/files_YYYYMMDD_HHMMSS.tar.gz -C /var/www/html/

# Restore permissions
chown -R www-data:www-data /var/www/html/used-auto-parts-store
chmod -R 755 /var/www/html/used-auto-parts-store
chmod -R 775 storage bootstrap/cache
```

---

## 🔄 Deployment Automation

### Deployment Script

```bash
#!/bin/bash
# deploy.sh - Automated deployment script

set -e

APP_DIR="/var/www/html/used-auto-parts-store"
BACKUP_DIR="/backup/deployment"
DATE=$(date +%Y%m%d_%H%M%S)

echo "Starting deployment at $(date)"

# Create deployment backup
echo "Creating backup..."
mkdir -p $BACKUP_DIR
tar -czf $BACKUP_DIR/pre_deploy_$DATE.tar.gz $APP_DIR

# Pull latest code
echo "Updating code..."
cd $APP_DIR
git pull origin main

# Install dependencies
echo "Installing dependencies..."
composer install --optimize-autoloader --no-dev
npm ci
npm run build

# Update database
echo "Running migrations..."
php artisan migrate --force

# Clear and rebuild caches
echo "Rebuilding caches..."
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Restart services
echo "Restarting services..."
systemctl reload php8.1-fpm
systemctl reload apache2

# Run health check
echo "Running health check..."
curl -f https://yourstore.com/health || {
    echo "Health check failed! Rolling back..."
    tar -xzf $BACKUP_DIR/pre_deploy_$DATE.tar.gz -C /
    systemctl reload php8.1-fpm
    systemctl reload apache2
    exit 1
}

echo "Deployment completed successfully at $(date)"
```

---

## 🧪 Post-Deployment Testing

### Automated Testing Script

```bash
#!/bin/bash
# post-deploy-test.sh

BASE_URL="https://yourstore.com"
ADMIN_EMAIL="admin@yourstore.com"
ADMIN_PASSWORD="your_admin_password"

echo "Running post-deployment tests..."

# Test homepage
curl -f $BASE_URL || { echo "Homepage test failed"; exit 1; }

# Test admin login page
curl -f $BASE_URL/admin/login || { echo "Admin login page test failed"; exit 1; }

# Test health endpoint
curl -f $BASE_URL/health || { echo "Health check failed"; exit 1; }

# Test database connection
php artisan tinker --execute="DB::connection()->getPdo(); echo 'Database OK';" || { echo "Database test failed"; exit 1; }

# Test cache
php artisan tinker --execute="Cache::put('test', 'value'); echo Cache::get('test');" || { echo "Cache test failed"; exit 1; }

# Test email configuration
php artisan tinker --execute="Mail::raw('Test', function(\$m) { \$m->to('test@example.com')->subject('Test'); }); echo 'Email OK';" || { echo "Email test failed"; exit 1; }

echo "All post-deployment tests passed!"
```

### Manual Testing Checklist

- [ ] Admin login functionality
- [ ] Dashboard loads with correct data
- [ ] Order management operations
- [ ] Customer management features
- [ ] Product management functionality
- [ ] Coupon system operations
- [ ] Report generation and export
- [ ] Settings management
- [ ] Email notifications
- [ ] PDF invoice generation
- [ ] File upload functionality
- [ ] Search and filtering
- [ ] Pagination
- [ ] Mobile responsiveness

---

## 📞 Support and Maintenance

### Maintenance Schedule

#### Daily
- [ ] Check system logs for errors
- [ ] Verify backup completion
- [ ] Monitor disk space and memory usage
- [ ] Check website availability

#### Weekly
- [ ] Review security logs
- [ ] Update system packages
- [ ] Clean temporary files
- [ ] Review performance metrics

#### Monthly
- [ ] Security audit
- [ ] Performance optimization review
- [ ] Backup restoration test
- [ ] SSL certificate renewal check

### Emergency Contacts

- **System Administrator**: admin@yourstore.com
- **Database Administrator**: dba@yourstore.com
- **Security Team**: security@yourstore.com
- **Development Team**: dev@yourstore.com

### Troubleshooting Resources

- **Application Logs**: `/var/www/html/used-auto-parts-store/storage/logs/`
- **Web Server Logs**: `/var/log/apache2/` or `/var/log/nginx/`
- **Database Logs**: `/var/log/mysql/`
- **System Logs**: `/var/log/syslog`

---

## 🎉 Go-Live Checklist

### Final Verification
- [ ] All tests passing
- [ ] SSL certificate valid
- [ ] DNS propagated
- [ ] Backups configured and tested
- [ ] Monitoring active
- [ ] Security hardening complete
- [ ] Performance optimized
- [ ] Documentation updated
- [ ] Team trained
- [ ] Support procedures in place

### Launch Announcement
- [ ] Stakeholders notified
- [ ] Users informed
- [ ] Support team ready
- [ ] Monitoring alerts active
- [ ] Rollback plan prepared

---

**Deployment Guide Version**: 1.0  
**Last Updated**: 2025-07-20  
**System Status**: Ready for Production  
**Prepared by**: Development Team

**🚀 SYSTEM IS PRODUCTION READY FOR DEPLOYMENT 🚀**