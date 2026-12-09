<?php
$host     = 'localhost';
$dbName   = 'jimenez2450362';
$username = 'jimenez2450362';
$password = 'jimenez2450362';

$pdoOptions = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
        $username,
        $password,
        $pdoOptions
    );
} catch (PDOException $e) {
    try {
        $pdo = new PDO(
            "mysql:host=127.0.0.1;dbname=$dbName;charset=utf8mb4",
            $username,
            $password,
            $pdoOptions
        );
    } catch (PDOException $inner) {
        exit('Database connection failed. Check jimenez2450362 credentials in config.php.');
    }
}

// CREATE TABLE ONLY (No CREATE DATABASE / USE to avoid #1044 Access Denied)
$pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS plants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plant_name VARCHAR(150) NOT NULL,
    variety VARCHAR(100) NOT NULL,
    growing_area VARCHAR(50) NOT NULL,
    quantity INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL);

$rowCount = (int)$pdo->query("SELECT COUNT(*) FROM plants")->fetchColumn();
if ($rowCount === 0) {
    $pdo->exec(<<<'SQL'
INSERT INTO plants (plant_name, variety, growing_area, quantity) VALUES
('Tomato', 'Cherry', 'Seedling Bed 1', 3),
('Pechay', 'Black Behi', 'Greenhouse Tray A', 45),
('Calamansi', 'Native Grafted', 'Shade House Section 2', 18);
SQL);
}
