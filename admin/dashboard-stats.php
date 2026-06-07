<?php
include('../config/db.php');

$stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE role = ?");
$stmt->execute(['restaurant']);
$total_restaurants = $stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE role = ?");
$stmt->execute(['user']);
$total_users = $stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COUNT(*) FROM foods WHERE status = ?");
$stmt->execute(['pending']);
$pending_approvals = $stmt->fetchColumn();

?>