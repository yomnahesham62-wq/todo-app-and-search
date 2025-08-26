<?php
include 'database.php';

$id = $_GET['id'];
$result = $conn->query("SELECT completed FROM tasks WHERE id=$id");
$task = $result->fetch_assoc();
$newStatus = $task['completed'] ? 0 : 1;

$conn->query("UPDATE tasks SET completed=$newStatus WHERE id=$id");

header("Location: index.php");
exit();
?>
