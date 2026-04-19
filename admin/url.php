<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();

}

if (!isset($_SESSION['users'])) {
    header("Location: ../php/login.php");
    exit();
}
?>