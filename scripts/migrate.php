<?php
/**
 * Database Migration Script
 * Usage: php scripts/migrate.php
 */

require_once __DIR__ . '/../config/config.php';

echo "==============================================\n";
echo " Digital Frame Store - Database Migration\n";
echo "==============================================\n\n";

// Database configuration
$host = DB_HOST;
$dbname = DB_NAME;
$username = DB_USER;
$password = DB_PASS;
$charset = DB_CHARSET;

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    echo "Connecting to database...\n";
    $pdo = new PDO($dsn, $username, $password, $options);
    echo "✓ Connected to database: $dbname\n\n";
    
    // Read SQL file
    $sqlFile = __DIR__ . '/../database.sql';
    if (!file_exists($sqlFile)) {
        throw new Exception("SQL file not found: $sqlFile");
    }
    
    echo "Reading SQL file...\n";
    $sql = file_get_contents($sqlFile);
    
    // Split SQL into individual statements
    $statements = array_filter(
        array_map('trim', explode(';', $sql)),
        function($stmt) {
            return !empty($stmt) && 
                   !preg_match('/^--/', $stmt) && 
                   !preg_match('/^\/\*/', $stmt);
        }
    );
    
    echo "Found " . count($statements) . " SQL statements\n\n";
    
    // Execute statements
    $executed = 0;
    $errors = 0;
    
    foreach ($statements as $i => $statement) {
        if (empty(trim($statement))) {
            continue;
        }
        
        try {
            $pdo->exec($statement);
            $executed++;
            
            // Progress indicator
            if ($executed % 5 === 0) {
                echo ".";
            }
        } catch (PDOException $e) {
            // Skip if table already exists
            if (strpos($e->getMessage(), 'already exists') !== false) {
                echo "⚠ Table already exists, skipping...\n";
            } else {
                echo "\n✗ Error in statement " . ($i + 1) . ": " . $e->getMessage() . "\n";
                $errors++;
            }
        }
    }
    
    echo "\n\n==============================================\n";
    echo " Migration Complete!\n";
    echo "==============================================\n";
    echo " Statements executed: $executed\n";
    echo " Errors: $errors\n";
    echo "==============================================\n\n";
    
    // Verify tables
    echo "Verifying tables...\n\n";
    
    $expectedTables = [
        'dfs_users',
        'dfs_customers',
        'dfs_addresses',
        'dfs_categories',
        'dfs_products',
        'dfs_product_images',
        'dfs_product_variants',
        'dfs_product_reviews',
        'dfs_orders',
        'dfs_order_items',
        'dfs_order_status_history',
        'dfs_coupons',
        'dfs_cart',
        'dfs_settings',
        'dfs_pages',
        'dfs_analytics',
        'dfs_activity_log',
        'dfs_sessions'
    ];
    
    $result = $pdo->query("SHOW TABLES LIKE 'dfs_%'");
    $existingTables = $result->fetchAll(PDO::FETCH_COLUMN);
    
    echo "Expected tables: " . count($expectedTables) . "\n";
    echo "Created tables: " . count($existingTables) . "\n\n";
    
    $missing = array_diff($expectedTables, $existingTables);
    if (!empty($missing)) {
        echo "⚠ Missing tables:\n";
        foreach ($missing as $table) {
            echo "  - $table\n";
        }
    } else {
        echo "✓ All tables created successfully!\n";
    }
    
    echo "\n";
    
    // Count default data
    $result = $pdo->query("SELECT COUNT(*) FROM dfs_categories");
    $categoryCount = $result->fetchColumn();
    
    $result = $pdo->query("SELECT COUNT(*) FROM dfs_pages");
    $pageCount = $result->fetchColumn();
    
    echo "Default data:\n";
    echo "  Categories: $categoryCount\n";
    echo "  Pages: $pageCount\n";
    echo "\n";
    
    echo "✓ Database migration completed successfully!\n\n";
    
} catch (PDOException $e) {
    echo "\n✗ Database Error: " . $e->getMessage() . "\n\n";
    echo "Please check:\n";
    echo "  1. Database credentials in config/config.php\n";
    echo "  2. Database server is running\n";
    echo "  3. Database user has proper permissions\n\n";
    exit(1);
} catch (Exception $e) {
    echo "\n✗ Error: " . $e->getMessage() . "\n\n";
    exit(1);
}
