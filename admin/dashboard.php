<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Fetch messages
$messages_res = $conn->query("SELECT * FROM messages ORDER BY created_at DESC");

// Fetch counts
$msg_count = $messages_res->num_rows;
$proj_count = $conn->query("SELECT COUNT(*) as c FROM projects")->fetch_assoc()['c'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - VishX</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-nav {
            display:flex; justify-content:space-between; align-items:center;
            padding: 1rem 0; margin-bottom: 2rem; border-bottom: 1px solid var(--glass-border);
        }
        .admin-nav a { color: white; text-decoration:none; margin-left: 1rem; }
        .stats { display:grid; grid-template-columns:1fr 1fr; gap:2rem; margin-bottom:2rem; }
        .stat-card { padding: 2rem; border-radius:1rem; text-align:center; }
        .stat-card h3 { font-size:2rem; color:var(--primary-color); }
        table { width:100%; border-collapse: collapse; margin-top:1rem; }
        th, td { text-align:left; padding: 1rem; border-bottom: 1px solid var(--glass-border); }
        th { color: var(--primary-color); }
    </style>
</head>
<body>
    <div class="container" style="padding-top:2rem;">
        <div class="admin-nav">
            <h2>VishX Admin</h2>
            <div>
                <a href="../index.php" target="_blank" style="margin-right:1rem;color:var(--text-muted);text-decoration:none;">View Site</a>
                <a href="manage_projects.php" class="btn btn-primary">Manage Projects</a>
                <a href="?logout=1" class="btn btn-outline" style="padding:0.5rem 1rem;">Logout</a>
            </div>
        </div>

        <div class="stats">
            <div class="stat-card glass">
                <h3><?= $msg_count ?></h3>
                <p>Messages Received</p>
            </div>
            <div class="stat-card glass">
                <h3><?= $proj_count ?></h3>
                <p>Projects Added</p>
            </div>
        </div>

        <h3>Recent Messages</h3>
        <div class="glass" style="border-radius:1rem; padding:1rem; overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($messages_res && $messages_res->num_rows > 0): ?>
                        <?php while($msg = $messages_res->fetch_assoc()): ?>
                            <tr>
                                <td><?= date('M d, Y', strtotime($msg['created_at'])) ?></td>
                                <td><?= htmlspecialchars($msg['name']) ?></td>
                                <td><a href="mailto:<?= htmlspecialchars($msg['email']) ?>" style="color:var(--secondary-color)"><?= htmlspecialchars($msg['email']) ?></a></td>
                                <td><?= nl2br(htmlspecialchars($msg['message'])) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" style="text-align:center;">No messages yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
