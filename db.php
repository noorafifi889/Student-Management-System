<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host    = 'localhost';
$db      = 'student_db';
$user    = 'root';
$pass    = '';  
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,     
    PDO::ATTR_EMULATE_PREPARES   => false,            
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Sorry, an error occurred while connecting to the database. Please try again later.");
}

function setFlashMessage($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type, 
        'text' => $message
    ];
}

function displayFlashMessage() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']); 
        
        $bgColor = ($flash['type'] === 'success') ? '#4caf50' : '#f44336';
        
        echo "
        <div style='background: {$bgColor}; color: #ffffff; padding: 12px 20px; margin-bottom: 20px; border-radius: 6px; font-weight: 500; box-shadow: 0 4px 6px rgba(0,0,0,0.15); font-family: \"Inter\", sans-serif; text-align: left; direction: ltr;'>
            " . htmlspecialchars($flash['text']) . "
        </div>
        ";
    }
}
?>