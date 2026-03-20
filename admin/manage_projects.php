<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Handle Add/Edit
$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_project'])) {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $image = trim($_POST['image']);
    $tech_stack = trim($_POST['tech_stack']);
    $demo_link = trim($_POST['demo_link']);
    $source_link = trim($_POST['source_link']);

    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE projects SET title=?, description=?, image=?, tech_stack=?, demo_link=?, source_link=? WHERE id=?");
        $stmt->bind_param("ssssssi", $title, $description, $image, $tech_stack, $demo_link, $source_link, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO projects (title, description, image, tech_stack, demo_link, source_link) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $title, $description, $image, $tech_stack, $demo_link, $source_link);
    }
    
    if($stmt->execute()) {
        $msg = "Project saved successfully!";
    } else {
        $msg = "Error saving project.";
    }
    $stmt->close();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM projects WHERE id = $id");
    header("Location: manage_projects.php");
    exit();
}

$projects = $conn->query("SELECT * FROM projects ORDER BY created_at DESC");

// Fetch for edit
$edit_proj = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM projects WHERE id = $id");
    if($res->num_rows > 0) $edit_proj = $res->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects - VishX Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-nav {
            display:flex; justify-content:space-between; align-items:center;
            padding: 1rem 0; margin-bottom: 2rem; border-bottom: 1px solid var(--glass-border);
        }
        .admin-nav a { color: white; text-decoration:none; margin-left: 1rem; }
        table { width:100%; border-collapse: collapse; margin-top:1rem; }
        th, td { text-align:left; padding: 1rem; border-bottom: 1px solid var(--glass-border); }
        th { color: var(--primary-color); }
        .form-row { display: grid; grid-template-columns:1fr 1fr; gap:1rem;}
    </style>
</head>
<body>
    <div class="container" style="padding-top:2rem;">
        <div class="admin-nav">
            <h2>Manage Projects</h2>
            <a href="dashboard.php" class="btn btn-outline" style="padding:0.5rem 1rem;">&larr; Dashboard</a>
        </div>

        <?php if($msg): ?>
            <div class="alert-success"><?= $msg ?></div>
        <?php endif; ?>

        <div class="glass" style="border-radius:1rem; padding:2rem; margin-bottom:2rem;">
            <h3><?= $edit_proj ? 'Edit' : 'Add New' ?> Project</h3>
            <form action="manage_projects.php" method="POST" style="margin-top:1.5rem;">
                <input type="hidden" name="id" value="<?= $edit_proj ? $edit_proj['id'] : '' ?>">
                <div class="form-row">
                    <div class="form-group">
                        <input type="text" name="title" class="form-control" placeholder="Project Title" value="<?= $edit_proj ? htmlspecialchars($edit_proj['title']) : '' ?>" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="image" class="form-control" placeholder="Image URL (e.g., ../assets/images/proj1.jpg or external url)" value="<?= $edit_proj ? htmlspecialchars($edit_proj['image']) : '' ?>">
                    </div>
                </div>
                <div class="form-group">
                    <input type="text" name="tech_stack" class="form-control" placeholder="Tech Stack (comma separated: React, Node, CSS)" value="<?= $edit_proj ? htmlspecialchars($edit_proj['tech_stack']) : '' ?>" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <input type="text" name="demo_link" class="form-control" placeholder="Live Demo URL (optional)" value="<?= $edit_proj ? htmlspecialchars($edit_proj['demo_link']) : '' ?>">
                    </div>
                    <div class="form-group">
                        <input type="text" name="source_link" class="form-control" placeholder="Source Code URL (optional)" value="<?= $edit_proj ? htmlspecialchars($edit_proj['source_link']) : '' ?>">
                    </div>
                </div>
                <div class="form-group">
                    <textarea name="description" class="form-control" placeholder="Project Description" required><?= $edit_proj ? htmlspecialchars($edit_proj['description']) : '' ?></textarea>
                </div>
                <button type="submit" name="save_project" class="btn btn-primary"><?= $edit_proj ? 'Update Project' : 'Add Project' ?></button>
                <?php if($edit_proj): ?>
                    <a href="manage_projects.php" class="btn btn-outline">Cancel Edit</a>
                <?php endif; ?>
            </form>
        </div>

        <h3>Existing Projects</h3>
        <div class="glass" style="border-radius:1rem; padding:1rem; overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Tech Stack</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($projects && $projects->num_rows > 0): ?>
                        <?php while($proj = $projects->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($proj['title']) ?></td>
                                <td><?= htmlspecialchars($proj['tech_stack']) ?></td>
                                <td>
                                    <a href="?edit=<?= $proj['id'] ?>" style="color:var(--secondary-color); margin-right:1rem; text-decoration:none;">Edit</a>
                                    <a href="?delete=<?= $proj['id'] ?>" style="color:#f87171; text-decoration:none;" onclick="return confirm('Delete this project?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" style="text-align:center;">No projects found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
