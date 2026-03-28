<?php
// Include database connection
require_once 'config.php';

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM registrations WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: admin.php');
    exit();
}

// Fetch all registrations
$stmt = $pdo->query("SELECT * FROM registrations ORDER BY registration_date DESC");
$registrations = $stmt->fetchAll();

$total = count($registrations);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - HackOrbit</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
            color: white;
            padding: 20px;
        }
        
        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .admin-header h1 {
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .admin-header h1 i {
            color: #6366F1;
        }
        
        .stats {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .stat-box {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 10px 20px;
            text-align: center;
        }
        
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #6366F1;
        }
        
        .stat-label {
            font-size: 12px;
            color: #94A3B8;
        }
        
        .admin-actions {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            color: white;
        }
        
        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        .btn-danger {
            background: #EF4444;
            color: white;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .logout-link {
            background: rgba(239, 68, 68, 0.2);
            color: #EF4444;
            padding: 8px 16px;
            border-radius: 10px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .logout-link:hover {
            background: rgba(239, 68, 68, 0.3);
        }
        
        .table-wrapper {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 20px;
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        th {
            color: #6366F1;
            font-weight: 600;
        }
        
        .delete-btn {
            color: #EF4444;
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 6px;
        }
        
        .delete-btn:hover {
            background: rgba(239, 68, 68, 0.2);
        }
        
        .no-data {
            text-align: center;
            padding: 50px;
            color: #64748B;
        }
        
        .no-data i {
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        @media (max-width: 768px) {
            .admin-header {
                flex-direction: column;
                text-align: center;
            }
            
            th, td {
                padding: 8px;
                font-size: 12px;
            }
            
            .btn {
                padding: 8px 12px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>
                <i class="fas fa-users"></i>
                HackOrbit Admin Panel
            </h1>
            <div class="stats">
                <div class="stat-box">
                    <div class="stat-number"><?php echo $total; ?></div>
                    <div class="stat-label">Total Registrations</div>
                </div>
                <a href="logout.php" class="logout-link">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
        
        <div class="admin-actions">
            <a href="export.php" class="btn btn-primary">
                <i class="fas fa-download"></i> Export CSV
            </a>
            <a href="index.html" class="btn btn-secondary">
                <i class="fas fa-globe"></i> View Website
            </a>
        </div>
        
        <div class="table-wrapper">
            <?php if (empty($registrations)): ?>
                <div class="no-data">
                    <i class="fas fa-inbox"></i>
                    <p>No registrations yet</p>
                    <p style="font-size: 12px; margin-top: 10px;">Registrations will appear here once users sign up</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>College</th>
                            <th>Team Name</th>
                            <th>Registered On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($registrations as $reg): ?>
                        <tr>
                            <td><?php echo $reg['id']; ?></td>
                            <td><?php echo htmlspecialchars($reg['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($reg['email']); ?></td>
                            <td><?php echo htmlspecialchars($reg['phone']); ?></td>
                            <td><?php echo htmlspecialchars($reg['college']); ?></td>
                            <td><?php echo htmlspecialchars($reg['team_name'] ?? '-'); ?></td>
                            <td><?php echo date('d M Y, h:i A', strtotime($reg['registration_date'])); ?></td>
                            <td>
                                <a href="?delete=<?php echo $reg['id']; ?>" class="delete-btn" onclick="return confirm('Delete this registration?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>