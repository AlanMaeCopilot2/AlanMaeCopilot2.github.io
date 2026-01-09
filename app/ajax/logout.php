<?php
session_start();
session_destroy();
header('Location: ../../app/vistas/login.php');
exit;
