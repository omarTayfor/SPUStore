# دليل نشر الموقع على الخادم

## متطلبات الخادم

### متطلبات النظام
- **PHP**: 8.1 أو أحدث
- **MySQL**: 8.0 أو أحدث (أو MariaDB 10.3+)
- **Web Server**: Apache 2.4+ أو Nginx 1.18+
- **Composer**: 2.0 أو أحدث
- **Node.js**: 16.0 أو أحدث (للتطوير)

### PHP Extensions المطلوبة
```
- BCMath PHP Extension
- Ctype PHP Extension
- cURL PHP Extension
- DOM PHP Extension
- Fileinfo PHP Extension
- JSON PHP Extension
- Mbstring PHP Extension
- OpenSSL PHP Extension
- PCRE PHP Extension
- PDO PHP Extension
- Tokenizer PHP Extension
- XML PHP Extension
- ZIP PHP Extension
- GD PHP Extension (للصور)
```

## إعداد البيئة

### 1. رفع الملفات
```bash
# رفع جميع ملفات المشروع عدا:
- /node_modules
- /vendor (سيتم تثبيتها على الخادم)
- /.env (سيتم إنشاؤها على الخادم)
- /storage/logs/*
- /storage/framework/cache/*
- /storage/framework/sessions/*
- /storage/framework/views/*
```

### 2. تثبيت Dependencies
```bash
# تثبيت Composer dependencies
composer install --optimize-autoloader --no-dev

# تثبيت NPM dependencies (إذا لزم الأمر)
npm install --production
npm run build
```

### 3. إعداد ملف البيئة
```bash
# نسخ ملف البيئة النموذجي
cp .env.example .env

# تعديل إعدادات قاعدة البيانات
nano .env
```

### إعدادات .env للإنتاج
```env
APP_NAME="متجر قطع الغيار المستعملة"
APP_ENV=production
APP_KEY=base64:YOUR_APP_KEY_HERE
APP_DEBUG=false
APP_URL=https://yourdomain.com

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=used_auto_parts_production
DB_USERNAME=your_db_username
DB_PASSWORD=your_secure_password

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MEMCACHED_HOST=127.0.0.1

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

PUSHER_APP_ID=
PUSHER_APP_KEY=
PUSHER_APP_SECRET=
PUSHER_HOST=
PUSHER_PORT=443
PUSHER_SCHEME=https
PUSHER_APP_CLUSTER=mt1

VITE_PUSHER_APP_KEY="${PUSHER_APP_KEY}"
VITE_PUSHER_HOST="${PUSHER_HOST}"
VITE_PUSHER_PORT="${PUSHER_PORT}"
VITE_PUSHER_SCHEME="${PUSHER_SCHEME}"
VITE_PUSHER_APP_CLUSTER="${PUSHER_APP_CLUSTER}"
```

### 4. إعداد قاعدة البيانات
```bash
# توليد مفتاح التطبيق
php artisan key:generate

# تشغيل الهجرات
php artisan migrate --force

# تشغيل البيانات التجريبية (اختياري)
php artisan db:seed --force

# تحسين التطبيق للإنتاج
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 5. إعداد الصلاحيات
```bash
# إعداد صلاحيات المجلدات
chmod -R 755 storage
chmod -R 755 bootstrap/cache
chmod -R 755 public/images

# إعداد ملكية الملفات (حسب إعداد الخادم)
chown -R www-data:www-data storage
chown -R www-data:www-data bootstrap/cache
chown -R www-data:www-data public/images
```

## إعداد Web Server

### Apache Configuration
```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    DocumentRoot /path/to/your/project/public
    
    <Directory /path/to/your/project/public>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/used-auto-parts-error.log
    CustomLog ${APACHE_LOG_DIR}/used-auto-parts-access.log combined
</VirtualHost>

<VirtualHost *:443>
    ServerName yourdomain.com
    DocumentRoot /path/to/your/project/public
    
    SSLEngine on
    SSLCertificateFile /path/to/certificate.crt
    SSLCertificateKeyFile /path/to/private.key
    
    <Directory /path/to/your/project/public>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/used-auto-parts-ssl-error.log
    CustomLog ${APACHE_LOG_DIR}/used-auto-parts-ssl-access.log combined
</VirtualHost>
```

### Nginx Configuration
```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /path/to/your/project/public;
    
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    
    index index.php;
    
    charset utf-8;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }
    
    error_page 404 /index.php;
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## إعداد SSL Certificate

### باستخدام Let's Encrypt
```bash
# تثبيت Certbot
sudo apt install certbot python3-certbot-apache

# الحصول على شهادة SSL
sudo certbot --apache -d yourdomain.com

# تجديد تلقائي للشهادة
sudo crontab -e
# إضافة السطر التالي:
0 12 * * * /usr/bin/certbot renew --quiet
```

## إعداد النسخ الاحتياطية التلقائية

### Database Backup Cron Job
```bash
# إضافة مهمة نسخ احتياطي يومية
crontab -e

# إضافة السطور التالية:
# نسخة احتياطية يومية في الساعة 2:00 صباحاً
0 2 * * * cd /path/to/your/project && php scripts/backup_database.php create

# تنظيف النسخ القديمة أسبوعياً
0 3 * * 0 cd /path/to/your/project && php scripts/backup_database.php cleanup 30
```

### Files Backup Cron Job
```bash
# نسخة احتياطية أسبوعية للملفات
0 1 * * 0 cd /path/to/your/project && php scripts/backup_files.php full

# تنظيف نسخ الملفات القديمة شهرياً
0 4 1 * * cd /path/to/your/project && php scripts/backup_files.php cleanup 12
```

## مراقبة الأداء

### Log Monitoring
```bash
# مراقبة ملفات السجل
tail -f storage/logs/laravel.log

# مراقبة سجلات Apache/Nginx
tail -f /var/log/apache2/used-auto-parts-error.log
tail -f /var/log/nginx/error.log
```

### Performance Monitoring
```bash
# مراقبة استخدام الذاكرة والمعالج
htop

# مراقبة مساحة القرص
df -h

# مراقبة قاعدة البيانات
mysql -u root -p -e "SHOW PROCESSLIST;"
```

## الأمان

### Security Headers
إضافة Headers الأمان في إعداد Web Server:
```
X-Content-Type-Options: nosniff
X-Frame-Options: DENY
X-XSS-Protection: 1; mode=block
Strict-Transport-Security: max-age=31536000; includeSubDomains
Content-Security-Policy: default-src 'self'
```

### Firewall Configuration
```bash
# إعداد UFW Firewall
sudo ufw enable
sudo ufw allow ssh
sudo ufw allow 'Apache Full'  # أو 'Nginx Full'
sudo ufw allow mysql
```

### File Permissions Security
```bash
# إعداد صلاحيات آمنة
find /path/to/your/project -type f -exec chmod 644 {} \;
find /path/to/your/project -type d -exec chmod 755 {} \;
chmod -R 755 storage bootstrap/cache
chmod 600 .env
```

## استكشاف الأخطاء

### مشاكل شائعة وحلولها

#### خطأ 500 Internal Server Error
```bash
# فحص ملفات السجل
tail -f storage/logs/laravel.log
tail -f /var/log/apache2/error.log

# التحقق من الصلاحيات
ls -la storage/
ls -la bootstrap/cache/

# إعادة تعيين التخزين المؤقت
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

#### مشاكل قاعدة البيانات
```bash
# اختبار الاتصال بقاعدة البيانات
php artisan tinker
>>> DB::connection()->getPdo();

# فحص حالة الهجرات
php artisan migrate:status
```

#### مشاكل الصور
```bash
# التحقق من صلاحيات مجلد الصور
ls -la public/images/
chmod -R 755 public/images/
chown -R www-data:www-data public/images/
```

## قائمة مراجعة النشر

### قبل النشر
- [ ] اختبار التطبيق في بيئة التطوير
- [ ] إنشاء نسخة احتياطية من البيانات الحالية
- [ ] التحقق من متطلبات الخادم
- [ ] إعداد ملف .env للإنتاج
- [ ] اختبار الاتصال بقاعدة البيانات

### أثناء النشر
- [ ] رفع الملفات للخادم
- [ ] تثبيت Dependencies
- [ ] تشغيل الهجرات
- [ ] إعداد الصلاحيات
- [ ] تكوين Web Server
- [ ] إعداد SSL Certificate

### بعد النشر
- [ ] اختبار جميع صفحات الموقع
- [ ] اختبار وظائف الأدمن
- [ ] اختبار استيراد CSV
- [ ] اختبار النسخ الاحتياطية
- [ ] إعداد المراقبة والتنبيهات
- [ ] توثيق إعدادات الخادم

## الصيانة الدورية

### يومياً
- مراجعة ملفات السجل
- فحص مساحة القرص الصلب
- مراقبة أداء قاعدة البيانات

### أسبوعياً
- تحديث النظام والحزم الأمنية
- مراجعة النسخ الاحتياطية
- فحص أداء الموقع

### شهرياً
- تحديث Laravel والحزم
- تنظيف ملفات السجل القديمة
- مراجعة إعدادات الأمان
- اختبار استعادة النسخ الاحتياطية