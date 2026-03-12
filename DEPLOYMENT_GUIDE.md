# National Education System - Production Deployment Guide

## 📋 Prerequisites

### Server Requirements
- **OS**: Ubuntu 22.04 LTS or higher (recommended)
- **PHP**: 8.2 or higher
- **Web Server**: Nginx or Apache
- **Database**: MySQL 8.0+ or PostgreSQL 14+
- **Cache**: Redis 6.0+
- **Memory**: Minimum 2GB RAM (4GB+ recommended)
- **Storage**: Minimum 20GB SSD
- **CPU**: 2+ cores recommended

### Required PHP Extensions
```bash
sudo apt install php8.2-fpm php8.2-cli php8.2-mysql php8.2-pgsql php8.2-redis \
    php8.2-mbstring php8.2-xml php8.2-bcmath php8.2-curl php8.2-zip php8.2-gd \
    php8.2-intl php8.2-opcache
```

---

## 🚀 Step-by-Step Deployment

### 1. Server Setup

#### Update System
```bash
sudo apt update && sudo apt upgrade -y
```

#### Install Required Software
```bash
# Install Nginx
sudo apt install nginx -y

# Install MySQL
sudo apt install mysql-server -y
sudo mysql_secure_installation

# Install Redis
sudo apt install redis-server -y
sudo systemctl enable redis-server
sudo systemctl start redis-server

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Node.js and NPM
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install nodejs -y
```

---

### 2. Database Setup

#### Create Database and User
```bash
sudo mysql -u root -p
```

```sql
CREATE DATABASE education_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'edu_user'@'localhost' IDENTIFIED BY 'secure_password_here';
GRANT ALL PRIVILEGES ON education_system.* TO 'edu_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### Optimize MySQL for Performance
Edit `/etc/mysql/mysql.conf.d/mysqld.cnf`:
```ini
[mysqld]
# Performance optimizations
innodb_buffer_pool_size = 1G
innodb_log_file_size = 256M
innodb_flush_log_at_trx_commit = 2
innodb_flush_method = O_DIRECT
max_connections = 200
query_cache_size = 64M
query_cache_limit = 2M
```

Restart MySQL:
```bash
sudo systemctl restart mysql
```

---

### 3. Application Deployment

#### Clone Repository
```bash
cd /var/www
sudo git clone https://github.com/your-org/national-education-system.git
cd national-education-system
```

#### Set Permissions
```bash
sudo chown -R www-data:www-data /var/www/national-education-system
sudo chmod -R 755 /var/www/national-education-system
sudo chmod -R 775 storage bootstrap/cache
```

#### Install Dependencies
```bash
# PHP dependencies
composer install --no-dev --optimize-autoloader

# JavaScript dependencies
npm install
npm run build
```

#### Configure Environment
```bash
cp env.production.example .env
nano .env
```

Update these critical values in `.env`:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.go.tz

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=education_system
DB_USERNAME=edu_user
DB_PASSWORD=your_secure_password

CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

REDIS_HOST=127.0.0.1
REDIS_PORT=6379
```

#### Generate Application Key
```bash
php artisan key:generate
```

#### Run Migrations
```bash
php artisan migrate --force
```

#### Seed Initial Data
```bash
# Seed roles
php artisan db:seed --class=RoleSeeder

# Seed geographic data (regions, districts, wards)
php artisan db:seed --class=GeoSeeder

# Optional: Seed sample data for testing
# php artisan db:seed --class=CompleteMaraRegionSeeder
```

#### Optimize Application
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

---

### 4. Web Server Configuration

#### Nginx Configuration
Create `/etc/nginx/sites-available/education-system`:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name your-domain.go.tz www.your-domain.go.tz;
    
    # Redirect to HTTPS
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name your-domain.go.tz www.your-domain.go.tz;
    
    root /var/www/national-education-system/public;
    index index.php index.html;
    
    # SSL Configuration (use Let's Encrypt)
    ssl_certificate /etc/letsencrypt/live/your-domain.go.tz/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/your-domain.go.tz/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;
    ssl_prefer_server_ciphers on;
    
    # Security Headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;
    add_header Content-Security-Policy "default-src 'self' http: https: data: blob: 'unsafe-inline'" always;
    
    # Logging
    access_log /var/log/nginx/education-system-access.log;
    error_log /var/log/nginx/education-system-error.log;
    
    # Client upload size
    client_max_body_size 20M;
    
    # Gzip compression
    gzip on;
    gzip_vary on;
    gzip_min_length 1024;
    gzip_types text/plain text/css text/xml text/javascript application/x-javascript application/xml+rss application/json;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        
        # Performance tuning
        fastcgi_buffering on;
        fastcgi_buffer_size 16k;
        fastcgi_buffers 16 16k;
        fastcgi_connect_timeout 300;
        fastcgi_send_timeout 300;
        fastcgi_read_timeout 300;
    }
    
    location ~ /\.(?!well-known).* {
        deny all;
    }
    
    # Cache static assets
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|woff|woff2|ttf|eot)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

Enable the site:
```bash
sudo ln -s /etc/nginx/sites-available/education-system /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

---

### 5. SSL Certificate (Let's Encrypt)

```bash
sudo apt install certbot python3-certbot-nginx -y
sudo certbot --nginx -d your-domain.go.tz -d www.your-domain.go.tz
```

Auto-renewal:
```bash
sudo certbot renew --dry-run
```

---

### 6. PHP Optimization

Edit `/etc/php/8.2/fpm/php.ini`:

```ini
; Performance
memory_limit = 256M
max_execution_time = 300
max_input_time = 300
upload_max_filesize = 20M
post_max_size = 20M

; OpCache (Critical for Performance)
opcache.enable=1
opcache.memory_consumption=256
opcache.interned_strings_buffer=16
opcache.max_accelerated_files=10000
opcache.validate_timestamps=0
opcache.save_comments=1
opcache.fast_shutdown=1

; Session
session.gc_maxlifetime = 7200
session.cookie_httponly = 1
session.cookie_secure = 1
```

Edit `/etc/php/8.2/fpm/pool.d/www.conf`:
```ini
pm = dynamic
pm.max_children = 50
pm.start_servers = 10
pm.min_spare_servers = 5
pm.max_spare_servers = 20
pm.max_requests = 500
```

Restart PHP-FPM:
```bash
sudo systemctl restart php8.2-fpm
```

---

### 7. Queue Worker Setup

Create systemd service `/etc/systemd/system/education-queue.service`:

```ini
[Unit]
Description=Education System Queue Worker
After=network.target

[Service]
Type=simple
User=www-data
Group=www-data
Restart=always
RestartSec=5s
ExecStart=/usr/bin/php /var/www/national-education-system/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600

[Install]
WantedBy=multi-user.target
```

Enable and start:
```bash
sudo systemctl enable education-queue
sudo systemctl start education-queue
sudo systemctl status education-queue
```

---

### 8. Scheduler Setup

Add to crontab:
```bash
sudo crontab -e -u www-data
```

Add this line:
```cron
* * * * * cd /var/www/national-education-system && php artisan schedule:run >> /dev/null 2>&1
```

---

### 9. Backup Configuration

Create backup script `/usr/local/bin/backup-education-system.sh`:

```bash
#!/bin/bash

# Configuration
APP_DIR="/var/www/national-education-system"
BACKUP_DIR="/backups/education-system"
DATE=$(date +%Y%m%d_%H%M%S)
RETENTION_DAYS=30

# Create backup directory
mkdir -p $BACKUP_DIR

# Database backup
mysqldump -u edu_user -p'your_password' education_system | gzip > $BACKUP_DIR/db_$DATE.sql.gz

# Application files backup
tar -czf $BACKUP_DIR/files_$DATE.tar.gz -C $APP_DIR storage public/uploads

# Remove old backups
find $BACKUP_DIR -name "*.gz" -mtime +$RETENTION_DAYS -delete

echo "Backup completed: $DATE"
```

Make executable:
```bash
sudo chmod +x /usr/local/bin/backup-education-system.sh
```

Add to crontab (daily at 2 AM):
```bash
sudo crontab -e
```
```cron
0 2 * * * /usr/local/bin/backup-education-system.sh >> /var/log/education-backup.log 2>&1
```

---

### 10. Monitoring & Logging

#### Log Rotation
Create `/etc/logrotate.d/education-system`:

```
/var/www/national-education-system/storage/logs/*.log {
    daily
    missingok
    rotate 14
    compress
    delaycompress
    notifempty
    create 0640 www-data www-data
    sharedscripts
}
```

#### System Monitoring
```bash
# Install monitoring tools
sudo apt install htop iotop nethogs -y

# Monitor queue workers
watch -n 1 'sudo systemctl status education-queue'

# Monitor logs
tail -f /var/www/national-education-system/storage/logs/laravel.log
```

---

### 11. Firewall Configuration

```bash
sudo ufw allow 22/tcp    # SSH
sudo ufw allow 80/tcp    # HTTP
sudo ufw allow 443/tcp   # HTTPS
sudo ufw enable
sudo ufw status
```

---

### 12. Create Super Admin User

```bash
cd /var/www/national-education-system
php artisan tinker
```

```php
$user = App\Models\User::create([
    'name' => 'System Administrator',
    'email' => 'admin@education.go.tz',
    'password' => bcrypt('SecurePassword123!'),
    'status' => 'active',
]);

$user->assignRole('super_admin');

// Create user scope (national level)
App\Models\UserScope::create([
    'user_id' => $user->id,
    'region_id' => null,  // null = national access
    'district_id' => null,
    'ward_id' => null,
    'school_id' => null,
]);

exit;
```

---

## 🔒 Security Checklist

- [ ] Change all default passwords
- [ ] Set `APP_DEBUG=false` in production
- [ ] Use strong database passwords
- [ ] Enable SSL/TLS (HTTPS)
- [ ] Configure firewall (UFW)
- [ ] Set proper file permissions (755 for directories, 644 for files)
- [ ] Disable directory listing in web server
- [ ] Keep system and packages updated
- [ ] Enable fail2ban for SSH protection
- [ ] Use Redis password if exposed
- [ ] Regular security audits
- [ ] Implement rate limiting
- [ ] Enable CSRF protection (Laravel default)
- [ ] Validate all user inputs
- [ ] Use prepared statements (Laravel default)

---

## 📊 Performance Verification

### Test Database Performance
```bash
cd /var/www/national-education-system
php artisan tinker
```

```php
// Test query performance
$start = microtime(true);
$stats = app(\App\Services\StatisticsService::class)->getSuperAdminStats();
$time = microtime(true) - $start;
echo "Query time: " . round($time * 1000, 2) . "ms\n";

// Should be < 100ms with cache, < 500ms without
```

### Test Cache
```bash
redis-cli
> KEYS *
> GET stats:super_admin
> TTL stats:super_admin
```

### Monitor Performance
```bash
# Check PHP-FPM status
curl http://localhost/status

# Check MySQL performance
mysql -u root -p -e "SHOW GLOBAL STATUS LIKE 'Slow_queries';"

# Check Redis performance
redis-cli --latency
```

---

## 🚨 Troubleshooting

### Issue: 500 Internal Server Error
```bash
# Check Laravel logs
tail -f storage/logs/laravel.log

# Check Nginx error log
sudo tail -f /var/log/nginx/education-system-error.log

# Check PHP-FPM log
sudo tail -f /var/log/php8.2-fpm.log
```

### Issue: Slow Performance
```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Rebuild caches
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

### Issue: Queue Not Processing
```bash
# Check queue worker status
sudo systemctl status education-queue

# Restart queue worker
sudo systemctl restart education-queue

# Check for failed jobs
php artisan queue:failed

# Retry failed jobs
php artisan queue:retry all
```

### Issue: Database Connection Failed
```bash
# Test MySQL connection
mysql -u edu_user -p education_system

# Check MySQL status
sudo systemctl status mysql

# Check Laravel database config
php artisan config:show database
```

---

## 📈 Scaling Recommendations

### For High Traffic (1000+ concurrent users):

1. **Use Load Balancer**: Nginx/HAProxy with multiple app servers
2. **Database Replication**: Master-slave MySQL setup
3. **Redis Cluster**: For distributed caching
4. **CDN**: CloudFlare or similar for static assets
5. **Separate Queue Server**: Dedicated server for background jobs
6. **Database Optimization**: Regular ANALYZE and OPTIMIZE tables
7. **Application Monitoring**: New Relic, DataDog, or Laravel Telescope
8. **Horizontal Scaling**: Add more application servers behind load balancer

---

## 📞 Maintenance Tasks

### Daily
- Monitor error logs
- Check disk space
- Verify backups completed

### Weekly
- Review application performance
- Check for failed queue jobs
- Update security patches

### Monthly
- Database optimization
- Review and archive old logs
- Security audit
- Performance testing
- Backup restoration test

---

## ✅ Post-Deployment Checklist

- [ ] Application accessible via HTTPS
- [ ] Database migrations completed
- [ ] Initial roles and permissions seeded
- [ ] Super admin account created
- [ ] Queue workers running
- [ ] Scheduler configured
- [ ] Backups configured and tested
- [ ] SSL certificate valid
- [ ] Firewall configured
- [ ] Monitoring set up
- [ ] Error logging working
- [ ] Cache working (Redis)
- [ ] Email sending working
- [ ] File uploads working
- [ ] All features tested
- [ ] Performance benchmarks met
- [ ] Security scan completed
- [ ] Documentation updated
- [ ] Team trained on system

---

**Deployment Date**: _______________
**Deployed By**: _______________
**Version**: 1.0
**Status**: Production Ready ✅

