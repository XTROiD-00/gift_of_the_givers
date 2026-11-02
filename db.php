<?php
// MySQL connection for Gift of the Givers
$host = '127.0.0.1';
$port = 3308;
$dbname = 'gift_of_the_givers';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        )
    );
} catch (PDOException $e) {
    http_response_code(500);
    die('Database connection failed. Check db.php and make sure MySQL is running on port 3308.<br><small>' . htmlspecialchars($e->getMessage()) . '</small>');
}

// The supplied database dump has no login table, so create a small admin table
// automatically the first time the project is opened.
$pdo->exec("CREATE TABLE IF NOT EXISTS users (
    UserID INT NOT NULL AUTO_INCREMENT,
    Username VARCHAR(100) NOT NULL UNIQUE,
    PasswordHash VARCHAR(255) NOT NULL,
    Role VARCHAR(50) NOT NULL DEFAULT 'Admin',
    CreatedAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (UserID)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

$count = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
if ($count === 0) {
    $stmt = $pdo->prepare('INSERT INTO users (Username, PasswordHash, Role) VALUES (?, ?, ?)');
    $stmt->execute(array('admin', password_hash('admin123', PASSWORD_DEFAULT), 'Admin'));
}
?>
