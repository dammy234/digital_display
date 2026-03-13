#!/bin/bash
#===============================================================================
# Digital Frame Store - Automated Installation Script
# Version: 1.0.0
# Description: Automated installation for Linux servers (Ubuntu/Debian/CentOS)
#===============================================================================

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Configuration
INSTALL_DIR="/var/www/html/digital-frame-store"
MYSQL_ROOT_PASS=""
DB_NAME="digital_frame_store"
DB_USER="dfs_user"
DB_PASS=""
SITE_EMAIL=""
SITE_URL=""

#-------------------------------------------------------------------------------
# Helper Functions
#-------------------------------------------------------------------------------

log_info() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

log_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

log_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

log_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

check_root() {
    if [ "$EUID" -ne 0 ]; then
        log_error "Please run as root or with sudo"
        exit 1
    fi
}

detect_os() {
    if [ -f /etc/os-release ]; then
        . /etc/os-release
        OS=$NAME
        VER=$VERSION_ID
        log_info "Detected OS: $OS $VER"
    else
        log_error "Cannot detect OS"
        exit 1
    fi
}

#-------------------------------------------------------------------------------
# Installation Steps
#-------------------------------------------------------------------------------

install_dependencies() {
    log_info "Installing system dependencies..."
    
    if [[ "$OS" == "Ubuntu" ]] || [[ "$OS" == "Debian" ]]; then
        apt update
        apt upgrade -y
        apt install -y apache2 mysql-server php php-mysql php-curl php-gd \
            php-mbstring php-xml php-zip php-intl php-cli unzip git curl \
            openssl certbot python3-certbot-apache libapache2-mod-php
    elif [[ "$OS" == "CentOS" ]] || [[ "$OS" == "Rocky Linux" ]]; then
        yum update -y
        yum install -y httpd mariadb-server mariadb php php-mysqlnd \
            php-curl php-gd php-mbstring php-xml php-zip php-intl \
            php-cli unzip git curl openssl certbot
        systemctl enable httpd
    else
        log_error "Unsupported OS: $OS"
        exit 1
    fi
    
    log_success "Dependencies installed"
}

setup_database() {
    log_info "Setting up database..."
    
    # Generate random password if not provided
    if [ -z "$DB_PASS" ]; then
        DB_PASS=$(openssl rand -base64 16)
    fi
    
    # Create database and user
    mysql -u root <<EOF
CREATE DATABASE IF NOT EXISTS ${DB_NAME} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASS}';
GRANT ALL PRIVILEGES ON ${DB_NAME}.* TO '${DB_USER}'@'localhost';
FLUSH PRIVILEGES;
EOF
    
    log_success "Database created: $DB_NAME"
    log_info "Database credentials saved to config file"
}

clone_repository() {
    log_info "Cloning repository to $INSTALL_DIR..."
    
    mkdir -p $INSTALL_DIR
    cd /var/www/html
    
    # If you have a Git repository, clone it
    # git clone https://github.com/yourusername/digital-frame-store.git
    
    # For now, we'll use the local files
    log_info "Repository ready at $INSTALL_DIR"
}

configure_application() {
    log_info "Configuring application..."
    
    cd $INSTALL_DIR
    
    # Copy config file
    cp config/config.example.php config/config.php
    
    # Generate encryption key
    ENC_KEY=$(openssl rand -base64 32)
    
    # Update config file
    sed -i "s|DB_NAME.*|DB_NAME', '${DB_NAME}');|" config/config.php
    sed -i "s|DB_USER.*|DB_USER', '${DB_USER}');|" config/config.php
    sed -i "s|DB_PASS.*|DB_PASS', '${DB_PASS}');|" config/config.php
    sed -i "s|ENCRYPTION_KEY.*|ENCRYPTION_KEY', '${ENC_KEY}');|" config/config.php
    
    log_success "Application configured"
}

setup_permissions() {
    log_info "Setting up permissions..."
    
    # Set ownership
    chown -R www-data:www-data $INSTALL_DIR
    
    # Set permissions
    find $INSTALL_DIR -type d -exec chmod 755 {} \;
    find $INSTALL_DIR -type f -exec chmod 644 {} \;
    
    # Special permissions for config
    chmod 600 $INSTALL_DIR/config/config.php
    
    # Create necessary directories
    mkdir -p $INSTALL_DIR/public/uploads
    mkdir -p $INSTALL_DIR/logs
    mkdir -p $INSTALL_DIR/cache
    mkdir -p $INSTALL_DIR/backup
    
    chown -R www-data:www-data $INSTALL_DIR/public/uploads
    chown -R www-data:www-data $INSTALL_DIR/logs
    chown -R www-data:www-data $INSTALL_DIR/cache
    
    chmod 755 $INSTALL_DIR/public/uploads
    chmod 755 $INSTALL_DIR/logs
    chmod 755 $INSTALL_DIR/cache
    
    log_success "Permissions configured"
}

setup_apache() {
    log_info "Configuring Apache virtual host..."
    
    cat > /etc/apache2/sites-available/digital-frame-store.conf <<EOF
<VirtualHost *:80>
    ServerName ${SITE_URL:-yourdomain.com}
    ServerAlias www.${SITE_URL:-yourdomain.com}
    DocumentRoot ${INSTALL_DIR}/public
    
    <Directory ${INSTALL_DIR}/public>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog \${APACHE_LOG_DIR}/dfs_error.log
    CustomLog \${APACHE_LOG_DIR}/dfs_access.log combined
    
    # Security headers
    Header always set X-Frame-Options "SAMEORIGIN"
    Header always set X-Content-Type-Options "nosniff"
    Header always set X-XSS-Protection "1; mode=block"
</VirtualHost>
EOF
    
    # Enable site and modules
    a2ensite digital-frame-store.conf
    a2enmod ssl rewrite headers expires
    a2dissite 000-default.conf
    
    log_success "Apache configured"
}

setup_ssl() {
    log_info "Setting up SSL certificate..."
    
    if [ ! -z "$SITE_URL" ] && [ "$SITE_URL" != "yourdomain.com" ]; then
        certbot --apache -d $SITE_URL -d www.$SITE_URL --non-interactive --agree-tos \
            --email $SITE_EMAIL
        log_success "SSL certificate installed"
    else
        log_warning "Skipping SSL - update SITE_URL and run certbot manually"
    fi
}

run_migrations() {
    log_info "Running database migrations..."
    
    cd $INSTALL_DIR
    php scripts/migrate.php
    
    log_success "Database migrations completed"
}

setup_cron() {
    log_info "Setting up cron jobs..."
    
    # Create cron file
    cat > /etc/cron.d/digital-frame-store <<EOF
# Digital Frame Store - Automated Tasks

# Daily backup at 2 AM
0 2 * * * www-data cd ${INSTALL_DIR} && php scripts/backup.php

# Clear cache every 6 hours
0 */6 * * * www-data cd ${INSTALL_DIR} && php scripts/clear-cache.php

# Abandoned cart emails daily at 10 AM
0 10 * * * www-data cd ${INSTALL_DIR} && php scripts/abandoned-cart.php

# Weekly database optimization (Sunday 3 AM)
0 3 * * 0 www-data mysql -u ${DB_USER} -p'${DB_PASS}' ${DB_NAME} -e "OPTIMIZE TABLE dfs_products; OPTIMIZE TABLE dfs_orders;"
EOF
    
    chmod 644 /etc/cron.d/digital-frame-store
    
    log_success "Cron jobs configured"
}

setup_firewall() {
    log_info "Configuring firewall..."
    
    if command -v ufw &> /dev/null; then
        ufw allow 'Apache Full'
        ufw allow 'SSH'
        log_success "Firewall configured"
    else
        log_warning "UFW not available - configure firewall manually"
    fi
}

create_admin_user() {
    log_info "Creating admin user..."
    
    echo ""
    echo "=============================================="
    echo " Admin User Creation"
    echo "=============================================="
    echo ""
    read -p "Enter admin username [admin]: " ADMIN_USER
    ADMIN_USER=${ADMIN_USER:-admin}
    
    read -sp "Enter admin password: " ADMIN_PASS
    echo ""
    
    read -sp "Confirm admin password: " ADMIN_PASS_CONFIRM
    echo ""
    
    if [ "$ADMIN_PASS" != "$ADMIN_PASS_CONFIRM" ]; then
        log_error "Passwords do not match"
        exit 1
    fi
    
    # Hash password and create user
    cd $INSTALL_DIR
    php scripts/create-admin.php --username="$ADMIN_USER" --password="$ADMIN_PASS"
    
    log_success "Admin user created: $ADMIN_USER"
}

print_summary() {
    echo ""
    echo "=============================================="
    echo -e "${GREEN}Installation Complete!${NC}"
    echo "=============================================="
    echo ""
    echo "Site URL: https://${SITE_URL:-yourdomain.com}"
    echo "Admin URL: https://${SITE_URL:-yourdomain.com}/admin"
    echo ""
    echo "Database Information:"
    echo "  Database: $DB_NAME"
    echo "  Username: $DB_USER"
    echo "  Password: $DB_PASS"
    echo ""
    echo "Important Files:"
    echo "  Config: $INSTALL_DIR/config/config.php"
    echo "  Logs: $INSTALL_DIR/logs/"
    echo "  Uploads: $INSTALL_DIR/public/uploads/"
    echo ""
    echo "Next Steps:"
    echo "  1. Login to admin panel"
    echo "  2. Configure payment gateways"
    echo "  3. Add your products"
    echo "  4. Test checkout process"
    echo "  5. Update DNS settings"
    echo ""
    echo -e "${YELLOW}Remember to:${NC}"
    echo "  - Change default admin password"
    echo "  - Update config.php with actual API keys"
    echo "  - Set DEBUG_MODE to false in production"
    echo ""
}

#-------------------------------------------------------------------------------
# Main Installation
#-------------------------------------------------------------------------------

main() {
    echo ""
    echo "=============================================="
    echo " Digital Frame Store Installer"
    echo " Version 1.0.0"
    echo "=============================================="
    echo ""
    
    check_root
    detect_os
    
    # Get configuration
    read -p "Enter site URL (e.g., mydigitalframe.com): " SITE_URL
    read -p "Enter admin email: " SITE_EMAIL
    read -p "Enter MySQL root password: " -s MYSQL_ROOT_PASS
    echo ""
    
    install_dependencies
    setup_database
    clone_repository
    configure_application
    setup_permissions
    setup_apache
    setup_ssl
    run_migrations
    setup_cron
    setup_firewall
    create_admin_user
    print_summary
}

# Run installation
main
