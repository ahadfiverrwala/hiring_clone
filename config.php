<?php
// Database Configuration for Hiring.Cafe
// Update these values according to your database setup

// Database 1 (currently used by most files)
$db_config = [
    'host' => 'localhost',
    'username' => 'uccum1oo9ko4y',
    'password' => 'ahad@server',
    'database' => 'dbfou31unhag6c'
];

// Database 2 (currently used by dashboard files)
// $db_config = [
//     'host' => 'localhost',
//     'username' => 'uccum1oo9ko4y',
//     'password' => 'ahad@server',
//     'database' => 'dbfou31unhag6c'
// ];

// Create database connection function
function getDBConnection() {
    global $db_config;
    $conn = new mysqli(
        $db_config['host'],
        $db_config['username'],
        $db_config['password'],
        $db_config['database']
    );
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

// Usage: $conn = getDBConnection();
?>

