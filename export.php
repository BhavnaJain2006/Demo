<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Fetch all registrations
$stmt = $pdo->query("SELECT * FROM registrations ORDER BY registration_date DESC");
$registrations = $stmt->fetchAll();

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="hackorbit_registrations_' . date('Y-m-d') . '.csv"');

$output = fopen('php://output', 'w');

// Add UTF-8 BOM for proper encoding
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Add headers
fputcsv($output, ['ID', 'Full Name', 'Email', 'Phone', 'College', 'Team Name', 'Registration Date']);

// Add data
foreach ($registrations as $reg) {
    fputcsv($output, [
        $reg['id'],
        $reg['full_name'],
        $reg['email'],
        $reg['phone'],
        $reg['college'],
        $reg['team_name'] ?? '',
        $reg['registration_date']
    ]);
}

fclose($output);
exit();
?>