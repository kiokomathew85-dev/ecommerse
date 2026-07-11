<?php
    // This is the path that works when called from admin/home.php
    include '../includes/conn.php'; 
    
    session_start();

    if(!isset($_SESSION['admin']) || trim($_SESSION['admin']) == ''){
        header('location: login.php');
        exit();
    }

    $conn = $pdo->open();

    // ... rest of your session code
?>