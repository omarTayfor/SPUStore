# تحسين أداء الخادم - Apache/Nginx

## إعدادات Apache (.htaccess)

```apache
# تفعيل ضغط Gzip
<IfModule mod_deflate.c>
    # ضغط ملفات HTML, CSS, JavaScript, Text, XML
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/xml
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE application/xml
    AddOutputFilterByType DEFLATE application/xhtml+xml
    AddOutputFilterByType DEFLATE application/rss+xml
    AddOutputFilterByType DEFLATE application/javascript
    AddOutputFilterByType DEFLATE application/x-javascript
    AddOutputFilterByType DEFLATE image/svg+xml
</IfModule>

# تفعيل التخزين المؤقت للمتصفح
<IfModule mod_expires.c>
    ExpiresActive On
    
    # الصور
    ExpiresByType image/jpg "access plus 1 month"
    ExpiresByType image/jpeg "access plus 1 month"
    ExpiresByType image/gif "access plus 1 month"
    ExpiresByType image/png "access plus 1 month"
    ExpiresByType image/svg+xml "access plus 1 month"
    ExpiresByType image/webp "access plus 1 month"
    
    # ملفات CSS و JavaScript
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresByType application/x-javascript "access plus 1 month"
    
    # الخطوط
    ExpiresByType font/woff "access plus 1 year"
    ExpiresByType font/woff2 "access plus 1 year"
    ExpiresByType application/font-woff "access plus 1 year"
    ExpiresByType application/font-woff2 "access plus 1 year"
    
    # ملفات HTML
    ExpiresByType text/html "access plus 1 hour"
</IfModule>

# إضافة Headers للأداء
<IfModule mod_headers.c>
    # إضافة Cache-Control headers
    <FilesMatch "\.(css|js|png|jpg|jpeg|gif|ico|svg|woff|woff2)$">
        Header set Cache-Control "max-age=2592000, public"
    </FilesMatch>
    
    # إزالة ETags
    Header unset ETag
    FileETag None
    
    # تحسين الأمان والأداء
    Header always set X-Content-Type-Options nosniff
    Header always set X-Frame-Options DENY
    Header always set X-XSS-Protection "1; mode=block"
</IfModule>

# تحسين PHP
<IfModule mod_php7.c>
    php_value memory_limit 256M
    php_value max_execution_time 30
    php_value max_input_time 30
    php_value post_max_size 50M
    php_value upload_max_filesize 50M
    php_value max_file_uploads 20
</IfModule>

# تحسين Apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    
    # إعادة توجيه إلى HTTPS
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
    
    # إزالة www
    RewriteCond %{HTTP_HOST} ^www\.(.*)$ [NC]
    RewriteRule ^(.*)$ https://%1/$1 [R=301,L]
</IfModule>
```

## إعدادات Nginx

```nginx
# تحسين الأداء العام
server {
    listen 80;
    listen 443 ssl http2;
    server_name your-domain.com;
    
    # إعدادات SSL
    ssl_certificate /path/to/certificate.crt;
    ssl_certificate_key /path/to/private.key;
    
    # تحسين SSL
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers ECDHE-RSA-AES256-GCM-SHA512:DHE-RSA-AES256-GCM-SHA512;
    ssl_prefer_server_ciphers off;
    
    # ضغط Gzip
    gzip on;
    gzip_vary on;
    gzip_min_length 1024;
    gzip_proxied any;
    gzip_comp_level 6;
    gzip_types
        text/plain
        text/css
        text/xml
        text/javascript
        application/json
        application/javascript
        application/xml+rss
        application/atom+xml
        image/svg+xml;
    
    # التخزين المؤقت للمتصفح
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|woff|woff2)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
        access_log off;
    }
    
    # تحسين PHP-FPM
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        
        # تحسين FastCGI
        fastcgi_buffer_size 128k;
        fastcgi_buffers 4 256k;
        fastcgi_busy_buffers_size 256k;
        fastcgi_temp_file_write_size 256k;
        fastcgi_read_timeout 240;
    }
    
    # تحسين الأمان
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;
    add_header Content-Security-Policy "default-src 'self' http: https: data: blob: 'unsafe-inline'" always;
}
```

## إعدادات PHP (php.ini)

```ini
; تحسين الذاكرة والأداء
memory_limit = 256M
max_execution_time = 30
max_input_time = 30
post_max_size = 50M
upload_max_filesize = 50M
max_file_uploads = 20

; تحسين OPcache
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=4000
opcache.revalidate_freq=60
opcache.fast_shutdown=1
opcache.enable_cli=1

; تحسين الجلسات
session.gc_maxlifetime=1440
session.gc_probability=1
session.gc_divisor=1000

; تحسين الأخطاء
display_errors=Off
log_errors=On
error_log=/var/log/php_errors.log
```

## إعدادات MySQL

```sql
-- تحسين إعدادات MySQL
SET GLOBAL innodb_buffer_pool_size = 1G;
SET GLOBAL innodb_log_file_size = 256M;
SET GLOBAL innodb_flush_log_at_trx_commit = 2;
SET GLOBAL query_cache_size = 64M;
SET GLOBAL query_cache_type = 1;
SET GLOBAL tmp_table_size = 64M;
SET GLOBAL max_heap_table_size = 64M;

-- تحسين الفهارس
CREATE INDEX idx_products_performance ON products (is_active, stock_quantity, created_at);
CREATE INDEX idx_products_search ON products (name, description);
CREATE INDEX idx_products_category_brand ON products (category_id, brand_id);
CREATE INDEX idx_orders_status_date ON orders (status, created_at);
CREATE INDEX idx_users_active ON users (is_active, created_at);
```

## نصائح إضافية للأداء

### 1. استخدام CDN
- استخدام CloudFlare أو AWS CloudFront
- تحسين تحميل الصور والملفات الثابتة

### 2. تحسين قاعدة البيانات
- استخدام Redis للتخزين المؤقت
- تحسين استعلامات قاعدة البيانات
- إضافة فهارس مناسبة

### 3. تحسين الكود
- استخدام Lazy Loading للصور
- ضغط ملفات CSS و JavaScript
- تحسين استعلامات Eloquent

### 4. مراقبة الأداء
- استخدام Laravel Telescope
- مراقبة استعلامات قاعدة البيانات البطيئة
- تحليل استخدام الذاكرة

### 5. إعدادات الخادم
- استخدام HTTP/2
- تفعيل ضغط Gzip/Brotli
- تحسين إعدادات PHP-FPM
