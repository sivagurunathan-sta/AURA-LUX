<?php 
error_reporting(0);
    include('../config/constants.php');
    include('login-check.php');
    
?>


<html>
    <head>
        <title>MEDICIAN ORDER WEBSITE - HOME PAGE</title>

        <link rel="stylesheet" href="../css/admin.css">
    </head>

    <body>
        <!-- Menu Section Starts -->
        <div class="menu text-center">
            <div class="Wrapper">
                <ul>
                    <li><a href="index.php">HOME</a></li>
                    <li><a href="manage-admin.php">ADMIN</a></li>
                    <li><a href="manage-category.php">CATEGORY</a></li>
                    <li><a href="manage-medician.php">MEDICIAN</a></li>
                    <li><a href="manage-order.php">ORDER</a></li>
                    <li><a href="logout.php">LOGOUT</a></li>
                </ul>
            </div>
        </div>
        <!-- Menu Section Ends -->