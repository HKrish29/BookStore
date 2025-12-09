<?php
// Place this file as: debug_check.php in your root folder
// Visit: http://localhost/bookstore1/debug_check.php

require_once('config/database.php');

echo "<h1>🔍 Database User Type Check</h1>";
echo "<style>
    body { font-family: Arial; padding: 20px; }
    table { border-collapse: collapse; width: 100%; margin: 20px 0; }
    th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
    th { background: #28a745; color: white; }
    .wrong { background: #ffcccc; }
    .correct { background: #ccffcc; }
</style>";

// Check all users
$stmt = $pdo->query("SELECT id, name, email, role, user_type FROM users ORDER BY id");
$users = $stmt->fetchAll();

echo "<h2>Current Users in Database:</h2>";
echo "<table>";
echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>User Type</th><th>Status</th></tr>";

foreach ($users as $user) {
    $status = '';
    $class = '';

    if (empty($user['user_type'])) {
        $status = '❌ EMPTY - WILL BREAK!';
        $class = 'wrong';
    } elseif (strpos($user['email'], 'admin') !== false && $user['user_type'] !== 'admin') {
        $status = '❌ Should be admin';
        $class = 'wrong';
    } elseif (strpos($user['email'], 'author') !== false && $user['user_type'] !== 'author') {
        $status = '❌ Should be author';
        $class = 'wrong';
    } elseif (strpos($user['email'], 'publisher') !== false && $user['user_type'] !== 'publisher') {
        $status = '❌ Should be publisher';
        $class = 'wrong';
    } elseif (strpos($user['email'], 'delivery') !== false && $user['user_type'] !== 'delivery_agent') {
        $status = '❌ Should be delivery_agent';
        $class = 'wrong';
    } else {
        $status = '✅ Correct';
        $class = 'correct';
    }

    echo "<tr class='$class'>";
    echo "<td>{$user['id']}</td>";
    echo "<td>{$user['name']}</td>";
    echo "<td>{$user['email']}</td>";
    echo "<td>{$user['role']}</td>";
    echo "<td><strong>{$user['user_type']}</strong></td>";
    echo "<td>{$status}</td>";
    echo "</tr>";
}

echo "</table>";

echo "<h2>🔧 If you see ❌ RED rows:</h2>";
echo "<ol>";
echo "<li>Go to phpMyAdmin</li>";
echo "<li>Select database: bookstore_db</li>";
echo "<li>Click SQL tab</li>";
echo "<li>Run the FIX_user_type.sql commands</li>";
echo "<li>Refresh this page</li>";
echo "</ol>";

echo "<h2>📋 Expected Values:</h2>";
echo "<ul>";
echo "<li>admin@bookstore.com → user_type = 'admin'</li>";
echo "<li>author@bookstore.com → user_type = 'author'</li>";
echo "<li>publisher@bookstore.com → user_type = 'publisher'</li>";
echo "<li>raj.delivery@bookstore.com → user_type = 'delivery_agent'</li>";
echo "<li>All others → user_type = 'customer'</li>";
echo "</ul>";
?>