<?php
include 'admin/db_connect.php';
header('Content-Type: text/plain');
try {
    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }
    echo "Database connected successfully!\n";
    $result = $conn->query("SELECT 1 FROM jobseeker LIMIT 1");
    if ($result !== false) {
        echo "Jobseeker table exists!\n";
    } else {
        echo "Jobseeker table missing or inaccessible: " . $conn->error . "\n";
        echo "Attempting to create jobseeker table...\n";
        $create_query = "CREATE TABLE IF NOT EXISTS jobseeker (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            lastname VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            contact VARCHAR(20) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        if ($conn->query($create_query)) {
            echo "Jobseeker table created successfully!\n";
        } else {
            echo "Failed to create jobseeker table: " . $conn->error . "\n";
        }
    }
    $email = 'test' . time() . '@example.com';
    $query = "INSERT INTO jobseeker (name, lastname, email, password, contact) VALUES ('Test', 'User', '$email', '" . md5('test123') . "', '1234567890')";
    if ($conn->query($query)) {
        echo "Test insert successful! Check jobseeker table.\n";
    } else {
        echo "Test insert failed: " . $conn->error . "\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>