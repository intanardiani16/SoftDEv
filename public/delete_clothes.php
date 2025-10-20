<?php
session_start();
require_once __DIR__ . '/../src/includes/functions.php';
require_once __DIR__ . '/../src/config/database.php';
redirect_if_not_logged_in();
$user = $_SESSION['loginuser'];

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) redirect('clothes.php');

$stmt = $koneksi->prepare('DELETE FROM clothes WHERE id = ? AND user_id = ?');
$stmt->bind_param('ii', $id, $user['id']);
$stmt->execute();
$stmt->close();

header('Location: clothes.php');
exit();
