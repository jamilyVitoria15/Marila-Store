<?php
session_start();
header('Content-Type: application/json');

$loggedIn = isset($_SESSION['email']);
echo json_encode(['loggedIn' => $loggedIn]);
?>