<?php
session_start();

if (isset($_SESSION['username'])) {
    header('Location: admin/clinic_dashboard.php');
} else {
    header('Location: admin/clinic_login.php');
}
exit();
