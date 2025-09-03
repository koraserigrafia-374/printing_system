<?php
// index.php - Archivo principal del sistema
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: app/views/auth/login.php');
} else {
    header('Location: app/views/dashboard/index.php');
}
exit;