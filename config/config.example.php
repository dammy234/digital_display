<?php
/**
 * Digital Frame Store - Configuration File
 * 
 * Copy this file to config.php and update with your settings
 */

// ============================================================================
// DATABASE SETTINGS
// ============================================================================
define('DB_HOST', 'localhost');
define('DB_NAME', 'digital_frame_store');
define('DB_USER', 'dfs_user');
define('DB_PASS', 'YourSecurePassword123!');
define('DB_CHARSET', 'utf8mb4');

// ============================================================================
// SITE SETTINGS
// ============================================================================
define('SITE_URL', 'https://yourdomain.com');
define('SITE_NAME', 'Digital Frame Store');
define('SITE_EMAIL', 'info@yourdomain.com');
define('SITE_PHONE', '+1-800-XXX-XXXX');
define('TIMEZONE', 'America/Toronto');
define('CURRENCY', 'CAD');
define('CURRENCY_SYMBOL', '$');

// ============================================================================
// SECURITY SETTINGS
// ============================================================================
define('ENCRYPTION_KEY', 'CHANGE_THIS_TO_32_RANDOM_CHARACTERS!');
define('SESSION_LIFETIME', 3600); // 1 hour
define('MAX_LOGIN_ATTEMPTS', 5);
define('PASSWORD_MIN_LENGTH', 8);
define('CSRF_TOKEN_EXPIRY', 3600);

// Debug Mode (set to false in production)
define('DEBUG_MODE', false);
define('ERROR_REPORTING', E_ALL);

// ============================================================================
// PAYMENT GATEWAY SETTINGS
// ============================================================================

// Stripe
define('STRIPE_MODE', 'test'); // 'test' or 'live'
define('STRIPE_PUBLIC_KEY', 'pk_test_xxxxx');
define('STRIPE_SECRET_KEY', 'sk_test_xxxxx');
define('STRIPE_WEBHOOK_SECRET', 'whsec_xxxxx');

// PayPal
define('PAYPAL_MODE', 'sandbox'); // 'sandbox' or 'live'
define('PAYPAL_CLIENT_ID', 'your-paypal-client-id');
define('PAYPAL_SECRET', 'your-paypal-secret');
define('PAYPAL_RETURN_URL', SITE_URL . '/payment/paypal/success');
define('PAYPAL_CANCEL_URL', SITE_URL . '/payment/paypal/cancel');

// Interac e-Transfer (Manual)
define('INTERAC_EMAIL', 'payments@yourdomain.com');
define('INTERAC_SECURITY_QUESTION', 'Order Number');
define('INTERAC_ENABLED', true);

// ============================================================================
// SHIPPING SETTINGS
// ============================================================================
define('FREE_SHIPPING_THRESHOLD', 150); // Free shipping over $150
define('DEFAULT_SHIPPING_COST', 9.99);
define('EXPRESS_SHIPPING_COST', 19.99);

// Canada Post API
define('CANADA_POST_ENABLED', true);
define('CANADA_POST_API_KEY', 'your-cp-api-key');
define('CANADA_POST_CUSTOMER_NUMBER', 'your-cp-customer-number');

// Shipping Zones
define('SHIPPING_ZONE_ON', 9.99);      // Ontario
define('SHIPPING_ZONE_QC', 12.99);     // Quebec
define('SHIPPING_ZONE_BC', 14.99);     // British Columbia
define('SHIPPING_ZONE_AB', 12.99);     // Alberta
define('SHIPPING_ZONE_OTHER', 15.99);  // Other provinces

// ============================================================================
// EMAIL SETTINGS (SMTP)
// ============================================================================
define('EMAIL_METHOD', 'smtp'); // 'smtp' or 'mail'
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls'); // 'tls' or 'ssl'
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
define('SMTP_FROM_EMAIL', 'noreply@yourdomain.com');
define('SMTP_FROM_NAME', 'Digital Frame Store');

// Email Recipients
define('ADMIN_EMAIL', 'admin@yourdomain.com');
define('SUPPORT_EMAIL', 'support@yourdomain.com');
define('SALES_EMAIL', 'sales@yourdomain.com');

// ============================================================================
// CACHE SETTINGS
// ============================================================================
define('CACHE_ENABLED', true);
define('CACHE_DRIVER', 'file'); // 'file', 'redis', 'memcached'
define('CACHE_TTL', 3600); // 1 hour
define('CACHE_PATH', __DIR__ . '/../cache/');

// Redis (if using)
define('REDIS_HOST', '127.0.0.1');
define('REDIS_PORT', 6379);
define('REDIS_PASSWORD', null);

// ============================================================================
// FILE UPLOAD SETTINGS
// ============================================================================
define('UPLOAD_PATH', __DIR__ . '/../public/uploads/');
define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024); // 5MB
define('UPLOAD_ALLOWED_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
define('IMAGE_QUALITY', 85);

// Product Image Sizes
define('IMAGE_THUMB_WIDTH', 200);
define('IMAGE_THUMB_HEIGHT', 200);
define('IMAGE_MEDIUM_WIDTH', 600);
define('IMAGE_MEDIUM_HEIGHT', 600);
define('IMAGE_LARGE_WIDTH', 1200);
define('IMAGE_LARGE_HEIGHT', 1200);

// ============================================================================
// PAGINATION SETTINGS
// ============================================================================
define('PRODUCTS_PER_PAGE', 12);
define('ORDERS_PER_PAGE', 20);
define('CUSTOMERS_PER_PAGE', 25);

// ============================================================================
// TAX SETTINGS
// ============================================================================
define('TAX_ENABLED', true);
define('TAX_GST', 0.05);   // 5% Federal
define('TAX_HST_ON', 0.13); // 13% Ontario
define('TAX_HST_NS', 0.15); // 15% Nova Scotia
define('TAX_HST_NB', 0.15); // 15% New Brunswick
define('TAX_HST_NL', 0.15); // 15% Newfoundland
define('TAX_HST_PE', 0.15); // 15% PEI
define('TAX_PST_BC', 0.07); // 7% BC
define('TAX_PST_MB', 0.07); // 7% Manitoba
define('TAX_PST_SK', 0.06); // 6% Saskatchewan
define('TAX_QST', 0.09975); // 9.975% Quebec

// ============================================================================
// INVENTORY SETTINGS
// ============================================================================
define('LOW_STOCK_THRESHOLD', 10);
define('OUT_OF_STOCK_THRESHOLD', 0);
define('ALLOW_BACKORDER', false);
define('TRACK_INVENTORY', true);

// ============================================================================
// ANALYTICS & TRACKING
// ============================================================================
define('GOOGLE_ANALYTICS_ID', 'G-XXXXXXXXXX');
define('GOOGLE_TAG_MANAGER_ID', 'GTM-XXXXXXX');
define('FACEBOOK_PIXEL_ID', 'XXXXXXXXXXXXXXX');
define('GOOGLE_CONVERSION_ID', 'AW-XXXXXXXXX');

// ============================================================================
// API SETTINGS
// ============================================================================
define('API_ENABLED', true);
define('API_RATE_LIMIT', 100); // Requests per hour
define('API_KEY_LENGTH', 32);

// ============================================================================
// MISCELLANEOUS
// ============================================================================
define('DATE_FORMAT', 'Y-m-d');
define('DATETIME_FORMAT', 'Y-m-d H:i:s');
define('DISPLAY_DATE_FORMAT', 'M d, Y');
define('DISPLAY_DATETIME_FORMAT', 'M d, Y h:i A');

define('ORDER_PREFIX', 'ORD-');
define('INVOICE_PREFIX', 'INV-');
define('CUSTOMER_PREFIX', 'CUST-');

define('SESSION_NAME', 'dfs_session');
define('COOKIE_LIFETIME', 30 * 24 * 3600); // 30 days

// ============================================================================
// DATABASE TABLE PREFIX
// ============================================================================
define('DB_PREFIX', 'dfs_');

// ============================================================================
// AUTO-GENERATED - DO NOT EDIT BELOW THIS LINE
// ============================================================================

// Set timezone
date_default_timezone_set(TIMEZONE);

// Error reporting
if (DEBUG_MODE) {
    error_reporting(ERROR_REPORTING);
    ini_set('display_errors', 1);
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/../logs/error.log');
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Base paths
define('BASE_PATH', dirname(__DIR__));
define('PUBLIC_PATH', BASE_PATH . '/public');
define('TEMPLATE_PATH', BASE_PATH . '/templates');
define('LOG_PATH', BASE_PATH . '/logs');

// URL paths
define('ASSETS_URL', SITE_URL . '/public/assets');
define('UPLOAD_URL', SITE_URL . '/public/uploads');
define('ADMIN_URL', SITE_URL . '/admin');
