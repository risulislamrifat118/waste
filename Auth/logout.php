<?php
    session_start();
    session_unset();
    session_destroy();
    header("Location: /wasteManagement/Waste-Management-System/Auth/login.php"); // Redirect to login
    exit();
?>