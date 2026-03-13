# Quick Reference Guide

## Essential Commands

### Installation
```bash
# Automated install
sudo ./scripts/install.sh

# Manual migration
php scripts/migrate.php

# Create admin user
php scripts/create-admin.php --username=admin --password=YourPassword
```

### Maintenance
```bash
# Backup database
php scripts/backup.php

# Clear cache
php scripts/clear-cache.php

# Security audit
php scripts/security-audit.php
```

### File Permissions
```bash
# Set ownership
sudo chown -R www-data:www-data /var/www/html/digital-frame-store

# Set directory permissions
sudo find /var/www/html/digital-frame-store -type d -exec chmod 755 {} \;

# Set file permissions
sudo find /var/www/html/digital-frame-store -type f -exec chmod 644 {} \;

# Protect config file
sudo chmod 600 /var/www/html/digital-frame-store/config/config.php
```

### Database Operations
```bash
# Login to database
mysql -u dfs_user -p digital_frame_store

# Backup database (manual)
mysqldump -u dfs_user -p digital_frame_store > backup.sql

# Restore database
mysql -u dfs_user -p digital_frame_store < backup.sql

# Optimize tables
mysql -u dfs_user -p -e "USE digital_frame_store; OPTIMIZE TABLE dfs_products; OPTIMIZE TABLE dfs_orders;"
```

### Log Files
```bash
# Application error log
tail -f /var/www/html/digital-frame-store/logs/error.log

# Apache access log
tail -f /var/log/apache2/dfs_access.log

# Apache error log
tail -f /var/log/apache2/dfs_error.log

# MySQL slow query log
tail -f /var/log/mysql/slow.log
```

### Service Management
```bash
# Apache
sudo systemctl restart apache2
sudo systemctl status apache2

# Nginx
sudo systemctl restart nginx
sudo systemctl status nginx

# MySQL
sudo systemctl restart mysql
sudo systemctl status mysql

# PHP-FPM
sudo systemctl restart php8.1-fpm
sudo systemctl status php8.1-fpm
```

### SSL Certificate
```bash
# Renew Let's Encrypt
sudo certbot renew

# Manual renewal
sudo certbot certonly --apache -d yourdomain.com

# Check expiry
sudo certbot certificates
```

### Git Operations
```bash
# Check status
git status

# Pull updates
git pull origin main

# View commit history
git log --oneline

# Stash changes
git stash

# Apply stash
git stash pop
```

---

## Configuration Quick Reference

### Database Settings (config/config.php)
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'digital_frame_store');
define('DB_USER', 'dfs_user');
define('DB_PASS', 'YourSecurePassword');
```

### Site Settings
```php
define('SITE_URL', 'https://yourdomain.com');
define('SITE_NAME', 'Digital Frame Store');
define('TIMEZONE', 'America/Toronto');
```

### Payment Gateway
```php
// Stripe
define('STRIPE_SECRET_KEY', 'sk_live_xxxxx');

// PayPal
define('PAYPAL_CLIENT_ID', 'your-client-id');
define('PAYPAL_SECRET', 'your-secret');
```

### Email (SMTP)
```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
```

---

## Cron Jobs Setup

```bash
# Edit crontab
crontab -e

# Add these lines:

# Daily backup at 2 AM
0 2 * * * cd /var/www/html/digital-frame-store && php scripts/backup.php

# Clear cache every 6 hours
0 */6 * * * cd /var/www/html/digital-frame-store && php scripts/clear-cache.php

# Abandoned cart emails at 10 AM daily
0 10 * * * cd /var/www/html/digital-frame-store && php scripts/abandoned-cart.php

# Weekly database optimization (Sunday 3 AM)
0 3 * * 0 mysql -u dfs_user -p'YourPassword' digital_frame_store -e "OPTIMIZE TABLE dfs_products; OPTIMIZE TABLE dfs_orders;"

# Daily log rotation
0 0 * * * /usr/sbin/logrotate /etc/logrotate.conf
```

---

## URL Structure

| Page | URL |
|------|-----|
| Homepage | https://yourdomain.com |
| Admin Dashboard | https://yourdomain.com/admin |
| Products | https://yourdomain.com/products |
| Product Detail | https://yourdomain.com/products/{slug} |
| Cart | https://yourdomain.com/cart |
| Checkout | https://yourdomain.com/checkout |
| Account | https://yourdomain.com/account |
| Orders | https://yourdomain.com/account/orders |
| About | https://yourdomain.com/pages/about-us |
| Contact | https://yourdomain.com/pages/contact-us |

---

## Default Credentials

**Admin Login (after setup):**
- URL: `/admin`
- Username: (your chosen username)
- Password: (your chosen password)

**Database:**
- Host: localhost
- Database: digital_frame_store
- User: dfs_user
- Password: (your secure password)

---

## Troubleshooting Quick Fixes

### White Screen of Death
```bash
# Enable debug mode
nano config/config.php
# Set: define('DEBUG_MODE', true);

# Check error log
tail -f /var/www/html/digital-frame-store/logs/error.log
```

### Permission Denied
```bash
sudo chown -R www-data:www-data /var/www/html/digital-frame-store
sudo chmod -R 755 /var/www/html/digital-frame-store
```

### Database Connection Failed
```bash
# Test connection
mysql -u dfs_user -p digital_frame_store

# Check MySQL status
sudo systemctl status mysql
```

### Cache Issues
```bash
php scripts/clear-cache.php
sudo systemctl restart apache2  # or nginx
```

---

## File Locations

| Purpose | Path |
|---------|------|
| Config File | `/var/www/html/digital-frame-store/config/config.php` |
| Database SQL | `/var/www/html/digital-frame-store/database.sql` |
| Scripts | `/var/www/html/digital-frame-store/scripts/` |
| Logs | `/var/www/html/digital-frame-store/logs/` |
| Backups | `/var/www/html/digital-frame-store/backup/` |
| Uploads | `/var/www/html/digital-frame-store/public/uploads/` |
| Templates | `/var/www/html/digital-frame-store/templates/` |

---

## Support Resources

- **Documentation**: `/docs` folder
- **GitHub Issues**: github.com/yourusername/digital-frame-store/issues
- **Error Logs**: `/var/www/html/digital-frame-store/logs/`
- **System Logs**: `/var/log/apache2/` or `/var/log/nginx/`

---

*Quick Reference v1.0 - March 2026*
