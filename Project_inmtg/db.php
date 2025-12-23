<?php
// db.php
session_start();

$host = 'localhost';
$db   = 'feedback_db';
$user = 'root'; // Default XAMPP user
$pass = '';     // Default XAMPP password

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     die("Database Connection Failed: " . $e->getMessage());
}

// =========================================================
// THE "DOWNGRADED" SENTIMENT ANALYSIS MODULE
// =========================================================
// This function simulates AI by scanning text for predefined keywords.
// It returns 1 for Positive, -1 for Negative, and 0 for Neutral.
function analyzeSentimentBasic($text) {
    $text = strtolower($text);
    
    $positiveWords = ['good', 'great', 'excellent', 'amazing', 'love', 'happy', 'best', 'awesome', 'satisfied', 'fast'];
    $negativeWords = ['bad', 'terrible', 'worst', 'hate', 'sad', 'disappointed', 'awful', 'poor', 'slow', 'rude'];

    $score = 0;

    // Simple keyword counting
    foreach ($positiveWords as $word) {
        if (strpos($text, " " . $word . " ") !== false || strpos($text, $word . " ") === 0 || strpos($text, " " . $word) === (strlen($text) - strlen($word) - 1)) {
            $score++;
        }
    }
    foreach ($negativeWords as $word) {
        if (strpos($text, " " . $word . " ") !== false || strpos($text, $word . " ") === 0 || strpos($text, " " . $word) === (strlen($text) - strlen($word) - 1)) {
            $score--;
        }
    }

    if ($score > 0) return 1;
    if ($score < 0) return -1;
    return 0;
}

// Helper function for HTML Header with Tailwind CDN
function pageHeader($title) {
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>' . $title . '</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-100 font-sans leading-normal tracking-normal">';
}
?>