<?php
include 'database.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM tasks WHERE id=$id");
$task = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $title = trim($_POST['title']);
    $completed = isset($_POST['completed']) ? 1 : 0;

    $conn->query("UPDATE tasks SET title='$title', completed=$completed WHERE id=$id");
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Task</title>
</head>
<body>
    <h2>Edit Task</h2>
    <form method="POST">
        <input type="text" name="title" value="<?= $task['title'] ?>">
        <label>
            <input type="checkbox" name="completed" <?= $task['completed'] ? 'checked' : '' ?>>
            Completed
        </label>
        <button type="submit" name="update">Update</button>
    </form>
    <a href="index.php">Back</a>
</body>
</html>
