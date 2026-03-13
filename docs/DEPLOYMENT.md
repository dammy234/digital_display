# Deployment Guide

## Quick Deployment Checklist

### Pre-Deployment

- [ ] Server meets minimum requirements
- [ ] Domain name configured
- [ ] SSL certificate ready
- [ ] Database credentials obtained
- [ ] SMTP credentials configured
- [ ] Payment gateway accounts created

### Deployment Steps

1. **Upload Files**
   ```bash
   # Via Git
   cd /var/www/html
   git clone https://github.com/yourusername/digital-frame-store.git
   
   # OR via SCP
   scp -r digital-frame-store user@server:/var/www/html/
   ```

2. **Set Permissions**
   ```bash
   cd /var/www/html/digital-frame-store
   sudo chown -R www-data:www-data .
   sudo find . -type d -exec chmod 755 {} \;
   sudo find . -type f -exec chmod 644 {} \;
   sudo chmod 600 config/config.php
   ```

3. **Configure Database**
   ```bash
   mysql -u root -p
   CREATE DATABASE digital_frame_store;
   CREATE USER 'dfs_user'@'localhost' IDENTIFIED BY 'SecurePassword123!';
   GRANT ALL PRIVILEGES ON digital_frame_store.* TO 'dfs_user'@'localhost';
   FLUSH PRIVILEGES;
   EXIT;
   ```

4. **Configure Application**
   ```bash
   cd config
   cp config.example.php config.php
   nano config.php
   # Update database credentials, site URL, encryption key
   ```

5. **Run Migrations**
   ```bash
   php scripts/migrate.php
   ```

6. **Create Admin User**
   ```bash
   php scripts/create-admin.php --username=admin --password=SecureAdminPass123!
   ```

7. **Configure Web Server**
   
   **Apache:**
   ```apache
   <VirtualHost *:80>
       ServerName yourdomain.com
       DocumentRoot /var/www/html/digital-frame-store/public
       
       <Directory /var/www/html/digital-frame-store/public>
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```
   
   **Nginx:**
   ```nginx
   server {
       listen 80;
       server_name yourdomain.com;
       root /var/www/html/digital-frame-store/public;
       index index.php index.html;
       
       location / {
           try_files $uri $uri/ /index.php?$query_string;
       }
       
       location ~ \.php$ {
           include snippets/fastcgi-php.conf;
           fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
       }
   }
   ```

8. **Install SSL Certificate**
   ```bash
   sudo certbot --apache -d yourdomain.com
   # OR
   sudo certbot --nginx -d yourdomain.com
   ```

9. **Setup Cron Jobs**
   ```bash
   crontab -e
   
   # Add these lines:
   0 2 * * * cd /var/www/html/digital-frame-store && php scripts/backup.php
   0 */6 * * * cd /var/www/html/digital-frame-store && php scripts/clear-cache.php
   0 10 * * * cd /var/www/html/digital-frame-store && php scripts/abandoned-cart.php
   ```

10. **Test Deployment**
    - [ ] Homepage loads
    - [ ] Admin login works
    - [ ] Product pages display
    - [ ] Add to cart works
    - [ ] Checkout process works
    - [ ] Payment gateway test mode works
    - [ ] Email notifications send
    - [ ] Admin dashboard accessible

### Post-Deployment

1. **Security Hardening**
   ```bash
   # Change default admin password
   # Remove installation scripts
   rm scripts/install.sh
   rm scripts/migrate.php
   
   # Disable error display
   # Edit config/config.php: define('DEBUG_MODE', false);
   ```

2. **Performance Optimization**
   ```bash
   # Enable caching
   # Edit config/config.php: define('CACHE_ENABLED', true);
   
   # Enable Gzip compression (Apache)
   # Add to .htaccess or apache config
   ```

3. **Monitoring Setup**
   - Setup uptime monitoring (UptimeRobot, Pingdom)
   - Configure error log monitoring
   - Setup Google Analytics
   - Configure email alerts

---

## Rollback Procedure

If deployment fails:

1. **Restore Database**
   ```bash
   cd /var/www/html/digital-frame-store
   php scripts/restore.php --file=backup-YYYY-MM-DD.sql.gz
   ```

2. **Restore Files**
   ```bash
   cd /var/www/html
   rm -rf digital-frame-store
   git checkout <previous-commit>
   ```

3. **Clear Cache**
   ```bash
   php scripts/clear-cache.php
   ```

---

## Troubleshooting

### Common Issues

**500 Internal Server Error**
- Check error logs: `tail -f /var/log/apache2/error.log`
- Verify file permissions
- Check PHP version compatibility

**Database Connection Error**
- Verify credentials in config.php
- Check MySQL service: `systemctl status mysql`
- Test connection: `mysql -u dfs_user -p`

**White Screen**
- Enable debug mode temporarily
- Check PHP error logs
- Verify all required extensions are installed

---

*Deployment Guide v1.0 - March 2026*
