<?php
include 'database.php';

if (isset($_POST['add'])) {
    $title = trim($_POST['title']);
    if ($title != "") {
        $conn->query("INSERT INTO tasks (title) VALUES ('$title')");
    }
    header("Location: index.php");
    exit();
}

$result = $conn->query("SELECT * FROM tasks ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>To-Do App</title>
</head>
<body>
    <h2>To-Do List</h2>
    <form method="POST" action="">
        <input type="text" name="title" placeholder="Enter new task">
        <button type="submit" name="add">Add Task</button>
    </form>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Task</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['title'] ?></td>
            <td><?= $row['completed'] ? 'Done' : 'Pending' ?></td>
            
                <td>
    <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> | 
    <a href="delete.php?id=<?= $row['id'] ?>">Delete</a> | 
    <a href="toggle.php?id=<?= $row['id'] ?>">Toggle</a>
</td>

            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
