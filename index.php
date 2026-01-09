<?php
session_start();

if (isset($_SESSION['usuario_id'])) {
    header('Location: /MyReminder/app/vistas/dashboard.php');
} else {
    header('Location: /MyReminder/app/vistas/login.php');
}
exit;
