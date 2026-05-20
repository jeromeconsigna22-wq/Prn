<?php
include 'auth.php';
include 'db.php';

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch current status to toggle it
$stmt = $db->prepare("SELECT status FROM tasks WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user_id]);
$task = $stmt->fetch();

$new_status = ($task['status'] == 'completed') ? 'pending' : 'completed';
$stmt = $db->prepare("UPDATE tasks SET status = ? WHERE id = ? AND user_id = ?");
$stmt->execute([$new_status, $id, $user_id]);

header("Location: dashboard.php");