<?php
/**
 * Database Backup Script
 * Usage: php scripts/backup.php [--full]
 */

require_once __DIR__ . '/../config/config.php';

echo "==============================================\n";
echo " Digital Frame Store - Database Backup\n";
echo "==============================================\n\n";

// Configuration
$backupDir = __DIR__ . '/../backup/';
$date = date('Y-m-d_H-i-s');
$backupFile = $backupDir . 'backup-' . $date . '.sql';
$backupFileGz = $backupFile . '.gz';

// Create backup directory if it doesn't exist
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
}

// Database configuration
$host = DB_HOST;
$dbname = DB_NAME;
$username = DB_USER;
$password = DB_PASS;

echo "Backup Configuration:\n";
echo "  Database: $dbname\n";
echo "  Host: $host\n";
echo "  Backup Directory: $backupDir\n\n";

// Check if mysqldump is available
$mysqldump = which_mysql();

if ($mysqldump) {
    echo "Using mysqldump: $mysqldump\n\n";
    
    // Build mysqldump command
    $command = sprintf(
        '%s --host=%s --user=%s --password=%s --databases %s --single-transaction --quick --lock-tables=false --result-file=%s',
        escapeshellarg($mysqldump),
        escapeshellarg($host),
        escapeshellarg($username),
        escapeshellarg($password),
        escapeshellarg($dbname),
        escapeshellarg($backupFile)
    );
    
    echo "Executing backup...\n";
    exec($command, $output, $returnCode);
    
    if ($returnCode === 0 && file_exists($backupFile)) {
        echo "✓ SQL backup created: $backupFile\n";
        
        // Compress backup
        echo "Compressing backup...\n";
        if (compressFile($backupFile, $backupFileGz)) {
            unlink($backupFile); // Remove uncompressed file
            echo "✓ Compressed backup created: $backupFileGz\n";
            $finalFile = $backupFileGz;
            $finalSize = filesize($finalFile);
        } else {
            $finalFile = $backupFile;
            $finalSize = filesize($finalFile);
        }
        
        // Convert size to human readable
        $sizeUnits = ['B', 'KB', 'MB', 'GB'];
        $sizeIndex = 0;
        while ($finalSize > 1024 && $sizeIndex < count($sizeUnits) - 1) {
            $finalSize /= 1024;
            $sizeIndex++;
        }
        
        echo "\n==============================================\n";
        echo " Backup Complete!\n";
        echo "==============================================\n";
        echo " File: " . basename($finalFile) . "\n";
        echo " Size: " . round($finalSize, 2) . ' ' . $sizeUnits[$sizeIndex] . "\n";
        echo " Location: $backupDir\n";
        echo "==============================================\n\n";
        
        // Cleanup old backups (keep last 10)
        cleanupOldBackups($backupDir);
        
    } else {
        echo "✗ Backup failed!\n";
        echo "Return code: $returnCode\n";
        if (!empty($output)) {
            echo "Output: " . implode("\n", $output) . "\n";
        }
        exit(1);
    }
} else {
    // Fallback to PHP-based backup
    echo "mysqldump not found, using PHP backup...\n\n";
    
    try {
        $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        
        $pdo = new PDO($dsn, $username, $password, $options);
        
        $tables = [];
        $result = $pdo->query('SHOW TABLES');
        while ($row = $result->fetch(PDO::FETCH_NUM)) {
            $tables[] = $row[0];
        }
        
        echo "Found " . count($tables) . " tables\n\n";
        
        $sql = "-- Digital Frame Store Database Backup\n";
        $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
        $sql .= "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
        $sql .= "SET time_zone = \"+00:00\";\n\n";
        
        foreach ($tables as $table) {
            echo "Backing up table: $table\n";
            
            $sql .= "-- Table structure for $table\n";
            $result = $pdo->query("SHOW CREATE TABLE $table");
            $createTable = $result->fetch();
            $sql .= $createTable['Create Table'] . ";\n\n";
            
            // Get table data
            $result = $pdo->query("SELECT * FROM $table");
            if ($result->rowCount() > 0) {
                $sql .= "-- Data for table $table\n";
                $columns = [];
                for ($i = 0; $i < $result->columnCount(); $i++) {
                    $meta = $result->getColumnMeta($i);
                    $columns[] = $meta['name'];
                }
                
                while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                    $values = array_map(function($val) use ($pdo) {
                        return $val === null ? 'NULL' : $pdo->quote($val);
                    }, $row);
                    $sql .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";
                }
                $sql .= "\n";
            }
        }
        
        file_put_contents($backupFile, $sql);
        echo "\n✓ Backup created: $backupFile\n";
        
    } catch (PDOException $e) {
        echo "✗ Database error: " . $e->getMessage() . "\n";
        exit(1);
    }
}

/**
 * Find mysqldump executable
 */
function which_mysql() {
    $paths = [
        '/usr/bin/mysqldump',
        '/usr/local/bin/mysqldump',
        '/usr/local/mysql/bin/mysqldump',
        'C:\\Program Files\\MySQL\\MySQL Server 8.0\\bin\\mysqldump.exe',
        'C:\\Program Files\\MySQL\\MySQL Server 5.7\\bin\\mysqldump.exe',
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path) && is_executable($path)) {
            return $path;
        }
    }
    
    // Try to find via which/where command
    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        exec('where mysqldump 2>nul', $output, $return);
        if ($return === 0 && !empty($output)) {
            return $output[0];
        }
    } else {
        exec('which mysqldump 2>/dev/null', $output, $return);
        if ($return === 0 && !empty($output)) {
            return $output[0];
        }
    }
    
    return null;
}

/**
 * Compress file using gzip
 */
function compressFile($source, $dest) {
    if (!function_exists('gzopen')) {
        return false;
    }
    
    $mode = 'wb9';
    $error = false;
    
    if ($fp_out = gzopen($dest, $mode)) {
        if ($fp_in = fopen($source, 'rb')) {
            while (!feof($fp_in)) {
                gzwrite($fp_out, fread($fp_in, 1024 * 512));
            }
            fclose($fp_in);
            gzclose($fp_out);
            return true;
        } else {
            $error = true;
        }
        gzclose($fp_out);
    }
    
    return false;
}

/**
 * Cleanup old backups, keep last 10
 */
function cleanupOldBackups($dir) {
    $files = glob($dir . 'backup-*.sql*');
    
    if (count($files) <= 10) {
        return;
    }
    
    usort($files, function($a, $b) {
        return filemtime($b) - filemtime($a);
    });
    
    echo "\nCleaning up old backups...\n";
    
    for ($i = 10; $i < count($files); $i++) {
        if (unlink($files[$i])) {
            echo "  Deleted: " . basename($files[$i]) . "\n";
        }
    }
    
    echo "Kept 10 most recent backups\n";
}
