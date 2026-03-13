<?php
/**
 * Create Admin User Script
 * Usage: php scripts/create-admin.php --username=admin --password=securepassword
 */

$options = getopt('', ['username:', 'password:']);

if (empty($options['username']) || empty($options['password'])) {
    echo "Usage: php scripts/create-admin.php --username=admin --password=securepassword\n";
    exit(1);
}

require_once __DIR__ . '/../config/config.php';

echo "==============================================\n";
echo " Digital Frame Store - Create Admin User\n";
echo "==============================================\n\n";

$username = $options['username'];
$password = $options['password'];

// Validate password
if (strlen($password) < PASSWORD_MIN_LENGTH) {
    echo "✗ Password must be at least " . PASSWORD_MIN_LENGTH . " characters\n";
    exit(1);
}

// Validate username
if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
    echo "✗ Username can only contain letters, numbers, and underscores\n";
    exit(1);
}

try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    echo "Connecting to database...\n";
    
    // Check if user already exists
    $stmt = $pdo->prepare("SELECT id FROM dfs_users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $username . '@admin.com']);
    
    if ($stmt->fetch()) {
        echo "✗ User already exists!\n";
        exit(1);
    }
    
    // Hash password
    $passwordHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    
    // Create user
    $customerNumber = 'CUST-' . strtoupper(uniqid());
    
    // Insert customer record
    $stmt = $pdo->prepare("INSERT INTO dfs_customers (customer_number, first_name, last_name, email) VALUES (?, ?, ?, ?)");
    $stmt->execute([$customerNumber, 'Admin', 'User', $username . '@admin.com']);
    $customerId = $pdo->lastInsertId();
    
    // Insert user record
    $stmt = $pdo->prepare("INSERT INTO dfs_users (customer_id, username, email, password_hash, role, status, email_verified_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$customerId, $username, $username . '@admin.com', $passwordHash, 'admin', 'active']);
    
    echo "✓ Admin user created successfully!\n\n";
    echo "Login Details:\n";
    echo "  Username: $username\n";
    echo "  Password: (your secure password)\n";
    echo "  Admin URL: " . SITE_URL . "/admin\n\n";
    echo "==============================================\n";
    echo " IMPORTANT: Change your password after login!\n";
    echo "==============================================\n\n";
    
} catch (PDOException $e) {
    echo "✗ Database error: " . $e->getMessage() . "\n";
    exit(1);
}
