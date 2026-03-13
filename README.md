# Digital Frame Store - E-Commerce Platform

## 🖼️ Professional Digital Photo Frame E-Commerce Website

A complete, versatile, and easily manageable online shopping platform specifically designed for digital frame businesses. Built for easy deployment on any Linux server.

---

## 📋 Table of Contents

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Usage](#usage)
- [Maintenance](#maintenance)
- [Security](#security)
- [Troubleshooting](#troubleshooting)
- [Support](#support)

---

## ✨ Features

### Core Features
- 🛒 **Complete E-Commerce Functionality**
  - Product catalog with categories
  - Shopping cart and checkout
  - Order management
  - Customer accounts
  - Guest checkout option

- 🎨 **Modern, Responsive Design**
  - Mobile-first responsive layout
  - Professional Canadian-themed design
  - Customizable colors and branding
  - French/English bilingual support

- 🔐 **Security Features**
  - SSL/HTTPS support
  - Password hashing (bcrypt)
  - CSRF protection
  - SQL injection prevention
  - XSS protection
  - Rate limiting

- 📊 **Admin Dashboard**
  - Sales analytics
  - Inventory management
  - Order processing
  - Customer management
  - Report generation

- 🚀 **Performance Optimizations**
  - Page caching
  - Image optimization
  - CDN ready
  - Database query optimization
  - Gzip compression

- 📦 **Shipping Integration**
  - Canada Post integration
  - UPS/FedEx support
  - Real-time shipping calculations
  - Multiple shipping zones

- 💳 **Payment Gateway Support**
  - Stripe
  - PayPal
  - Interac e-Transfer
  - Credit/Debit cards

---

## 📦 Requirements

### Server Requirements
- **OS**: Linux (Ubuntu 20.04+, Debian 10+, CentOS 7+)
- **RAM**: Minimum 2GB (4GB recommended)
- **Storage**: 10GB minimum
- **CPU**: 2 cores minimum

### Software Requirements
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **PHP**: 8.1 or higher
- **Database**: MySQL 8.0+ or MariaDB 10.5+
- **Extensions**: 
  - php-mysql
  - php-curl
  - php-gd
  - php-mbstring
  - php-xml
  - php-zip
  - php-intl
- **Other**:
  - Composer 2.x
  - Git
  - SSL Certificate (Let's Encrypt recommended)

---

## 🚀 Installation

### Quick Install (Automated)

```bash
# Download and run the installer
cd /var/www/html
git clone https://github.com/yourusername/digital-frame-store.git
cd digital-frame-store
chmod +x scripts/install.sh
sudo ./scripts/install.sh
```

### Manual Installation

#### Step 1: Install Dependencies

```bash
# Update system
sudo apt update && sudo apt upgrade -y  # Ubuntu/Debian
# OR
sudo yum update -y  # CentOS/RHEL

# Install Apache, MySQL, PHP (LAMP Stack)
sudo apt install apache2 mysql-server php php-mysql php-curl php-gd php-mbstring php-xml php-zip php-intl -y

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

#### Step 2: Clone Repository

```bash
cd /var/www/html
sudo git clone https://github.com/yourusername/digital-frame-store.git
sudo chown -R www-data:www-data digital-frame-store
sudo chmod -R 755 digital-frame-store
```

#### Step 3: Database Setup

```bash
# Login to MySQL
sudo mysql -u root -p

# Create database and user
CREATE DATABASE digital_frame_store;
CREATE USER 'dfs_user'@'localhost' IDENTIFIED BY 'YourSecurePassword123!';
GRANT ALL PRIVILEGES ON digital_frame_store.* TO 'dfs_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### Step 4: Configure Application

```bash
# Navigate to config directory
cd /var/www/html/digital-frame-store/config

# Copy configuration template
cp config.example.php config.php

# Edit configuration
sudo nano config.php
```

Update the following in `config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'digital_frame_store');
define('DB_USER', 'dfs_user');
define('DB_PASS', 'YourSecurePassword123!');
define('SITE_URL', 'https://yourdomain.com');
define('SITE_NAME', 'Digital Frame Store');
```

#### Step 5: Run Database Migrations

```bash
cd /var/www/html/digital-frame-store
php scripts/migrate.php
```

#### Step 6: Configure Virtual Host

**Apache Configuration:**
```bash
sudo nano /etc/apache2/sites-available/digital-frame-store.conf
```

```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
    DocumentRoot /var/www/html/digital-frame-store/public
    
    <Directory /var/www/html/digital-frame-store/public>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/dfs_error.log
    CustomLog ${APACHE_LOG_DIR}/dfs_access.log combined
</VirtualHost>
```

```bash
# Enable site and SSL
sudo a2ensite digital-frame-store.conf
sudo a2enmod ssl rewrite
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com
sudo systemctl restart apache2
```

**Nginx Configuration:**
```bash
sudo nano /etc/nginx/sites-available/digital-frame-store
```

```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/html/digital-frame-store/public;
    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }
}
```

```bash
# Enable site and get SSL
sudo ln -s /etc/nginx/sites-available/digital-frame-store /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
```

---

## ⚙️ Configuration

### Environment Configuration

Edit `config/config.php`:

```php
// Database Settings
define('DB_HOST', 'localhost');
define('DB_NAME', 'digital_frame_store');
define('DB_USER', 'dfs_user');
define('DB_PASS', 'YourSecurePassword123!');
define('DB_CHARSET', 'utf8mb4');

// Site Settings
define('SITE_URL', 'https://yourdomain.com');
define('SITE_NAME', 'Digital Frame Store');
define('SITE_EMAIL', 'info@yourdomain.com');
define('TIMEZONE', 'America/Toronto');

// Security
define('ENCRYPTION_KEY', 'your-32-character-random-key-here');
define('SESSION_LIFETIME', 3600);
define('MAX_LOGIN_ATTEMPTS', 5);

// Payment Gateway
define('STRIPE_PUBLIC_KEY', 'pk_live_xxxxx');
define('STRIPE_SECRET_KEY', 'sk_live_xxxxx');
define('PAYPAL_CLIENT_ID', 'your-paypal-client-id');
define('PAYPAL_SECRET', 'your-paypal-secret');

// Shipping
define('CANADA_POST_API_KEY', 'your-cp-api-key');
define('FREE_SHIPPING_THRESHOLD', 150);

// Email (SMTP)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
define('SMTP_FROM_NAME', 'Digital Frame Store');
```

### Product Configuration

Add your digital frame products via Admin Dashboard:
1. Login to `/admin`
2. Navigate to Products > Add New
3. Upload product images
4. Set pricing and inventory
5. Configure shipping options

---

## 📖 Usage

### Customer Features

**Browse Products:**
- Visit `https://yourdomain.com`
- Browse categories or use search
- View product details and reviews

**Make a Purchase:**
1. Add items to cart
2. Proceed to checkout
3. Enter shipping information
4. Select payment method
5. Complete purchase
6. Receive order confirmation email

**Customer Account:**
- Register/Login at `/account`
- View order history
- Track shipments
- Manage addresses
- Update profile

### Admin Dashboard

**Access:** `https://yourdomain.com/admin`

**Default Credentials:**
- Username: `admin`
- Password: (set during installation)

**Admin Features:**
- **Dashboard**: Sales overview, recent orders
- **Products**: Add/edit/delete products, manage inventory
- **Orders**: View, process, update order status
- **Customers**: Manage customer accounts
- **Analytics**: Sales reports, traffic stats
- **Settings**: Configure store settings

---

## 🔧 Maintenance

### Daily Tasks

```bash
# Check error logs
tail -f /var/www/html/digital-frame-store/logs/error.log
tail -f /var/log/apache2/dfs_error.log

# Monitor disk space
df -h

# Check database size
mysql -u dfs_user -p -e "USE digital_frame_store; SELECT table_name, table_rows, data_length FROM information_schema.tables WHERE table_schema = 'digital_frame_store';"
```

### Weekly Tasks

```bash
# Backup database
cd /var/www/html/digital-frame-store
php scripts/backup.php

# Clear cache
php scripts/clear-cache.php

# Update inventory alerts
php scripts/inventory-alert.php
```

### Monthly Tasks

```bash
# Security updates
sudo apt update
sudo apt upgrade -y

# Check for application updates
cd /var/www/html/digital-frame-store
git pull origin main

# Run database optimizations
mysql -u dfs_user -p -e "USE digital_frame_store; OPTIMIZE TABLE products; OPTIMIZE TABLE orders; OPTIMIZE TABLE customers;"

# Review and archive old orders
php scripts/archive-orders.php
```

### Automated Maintenance (Cron Jobs)

Add to crontab (`crontab -e`):

```bash
# Daily backup at 2 AM
0 2 * * * cd /var/www/html/digital-frame-store && php scripts/backup.php

# Clear cache every 6 hours
0 */6 * * * cd /var/www/html/digital-frame-store && php scripts/clear-cache.php

# Send abandoned cart emails daily at 10 AM
0 10 * * * cd /var/www/html/digital-frame-store && php scripts/abandoned-cart.php

# Weekly database optimization (Sunday 3 AM)
0 3 * * 0 mysql -u dfs_user -p'YourPassword' -e "USE digital_frame_store; OPTIMIZE TABLE products; OPTIMIZE TABLE orders;"

# Daily log rotation
0 0 * * * /usr/sbin/logrotate /etc/logrotate.conf
```

### Backup Procedures

**Manual Backup:**
```bash
cd /var/www/html/digital-frame-store
php scripts/backup.php --full
```

**Restore from Backup:**
```bash
php scripts/restore.php --file=backup-2026-03-13.sql.gz
```

**Backup Location:** `/var/www/html/digital-frame-store/backup/`

---

## 🔒 Security

### Best Practices

1. **Keep Software Updated**
   ```bash
   # Update system packages weekly
   sudo apt update && sudo apt upgrade -y
   
   # Update application
   cd /var/www/html/digital-frame-store
   git pull origin main
   php scripts/migrate.php
   ```

2. **Strong Passwords**
   - Minimum 12 characters
   - Mix of uppercase, lowercase, numbers, symbols
   - Change admin passwords every 90 days

3. **SSL Certificate**
   ```bash
   # Renew Let's Encrypt certificate
   sudo certbot renew
   ```

4. **Firewall Configuration**
   ```bash
   # Enable UFW firewall
   sudo ufw enable
   sudo ufw allow 22/tcp    # SSH
   sudo ufw allow 80/tcp    # HTTP
   sudo ufw allow 443/tcp   # HTTPS
   sudo ufw status
   ```

5. **Database Security**
   ```sql
   -- Use strong passwords
   -- Limit user privileges
   -- Regular password rotation
   ```

6. **File Permissions**
   ```bash
   # Set correct permissions
   find /var/www/html/digital-frame-store -type f -exec chmod 644 {} \;
   find /var/www/html/digital-frame-store -type d -exec chmod 755 {} \;
   chmod 600 /var/www/html/digital-frame-store/config/config.php
   chown -R www-data:www-data /var/www/html/digital-frame-store
   ```

7. **Security Headers** (Add to Apache/Nginx config)
   ```apache
   Header always set X-Frame-Options "SAMEORIGIN"
   Header always set X-Content-Type-Options "nosniff"
   Header always set X-XSS-Protection "1; mode=block"
   Header always set Strict-Transport-Security "max-age=31536000"
   ```

### Security Scan

```bash
# Run security audit
php scripts/security-audit.php

# Check file integrity
php scripts/integrity-check.php
```

---

## 🐛 Troubleshooting

### Common Issues

**1. White Screen of Death**
```bash
# Enable error reporting
# Edit config/config.php
define('DEBUG_MODE', true);

# Check error logs
tail -f /var/www/html/digital-frame-store/logs/error.log
```

**2. Database Connection Error**
```bash
# Test database connection
php scripts/test-db.php

# Check MySQL service
sudo systemctl status mysql

# Verify credentials in config.php
```

**3. Permission Denied Errors**
```bash
# Fix permissions
sudo chown -R www-data:www-data /var/www/html/digital-frame-store
sudo chmod -R 755 /var/www/html/digital-frame-store
sudo chmod 600 /var/www/html/digital-frame-store/config/config.php
```

**4. Slow Performance**
```bash
# Enable query logging
# Check slow queries
mysql -u dfs_user -p -e "SHOW PROCESSLIST;"

# Optimize database
mysql -u dfs_user -p -e "USE digital_frame_store; OPTIMIZE TABLE products; OPTIMIZE TABLE orders;"

# Clear cache
php scripts/clear-cache.php

# Check server resources
top
free -h
df -h
```

**5. Email Not Sending**
```bash
# Test email configuration
php scripts/test-email.php

# Check SMTP credentials in config.php
# Verify SMTP credentials are correct
# Check spam folder
```

**6. Payment Gateway Errors**
```bash
# Test payment gateway
php scripts/test-payment.php

# Verify API keys in config.php
# Check gateway status (Stripe/PayPal dashboard)
```

### Support Resources

- **Documentation**: `/docs` folder
- **Error Logs**: `/var/www/html/digital-frame-store/logs/`
- **System Logs**: `/var/log/apache2/` or `/var/log/nginx/`
- **Database Logs**: `/var/log/mysql/`

---

## 📞 Support

### Getting Help

- **Documentation**: See `/docs` folder for detailed guides
- **GitHub Issues**: Report bugs at github.com/yourusername/digital-frame-store/issues
- **Email Support**: support@yourdomain.com
- **Community Forum**: forum.yourdomain.com

### Version Information

- **Current Version**: 1.0.0
- **Last Updated**: March 2026
- **PHP Version**: 8.1+
- **License**: MIT License

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 🙏 Credits

- Developed for Digital Frame Canada Business
- Built with ❤️ for Canadian entrepreneurs
- Special thanks to all contributors

---

## 📈 Changelog

### Version 1.0.0 (March 2026)
- Initial release
- Complete e-commerce functionality
- Admin dashboard
- Payment gateway integration
- Shipping calculator
- Customer accounts
- Mobile responsive design
- Bilingual support (EN/FR)

---

*Happy Selling! 🚀*
