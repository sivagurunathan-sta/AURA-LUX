<?php include('../config/constants.php'); ?>

<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login - Medician Order System</title>
        <link rel="stylesheet" href="../css/login.css">
        <link href='https://unpkg.com/boxicons@2.1.4/css/
    boxicons.min.css' rel='stylesheet'>
    </head>

    <body>

        <div class="wrapper">
            <form action="">
            <h1 class="text-center">Login</h1>
            

            <?php
                if(isset($_SESSION['login']))
                {
                    echo $_SESSION['login'];
                    unset($_SESSION['login']);
                }

                if(isset($_SESSION['no-login-message']))
                {
                    echo $_SESSION['no-login-message'];
                    unset ($_SESSION['no-login-message']);
                }
            ?>
            <br>
            </form>

            <!-- login form start here -->
            <form action="" method="post" class="text-center">
                
            <div class="input-box">
                <input type="text" name="username"  placeholder="Enter Username" class=".wrapper .btn" required><br><br>
                <i class='bx bxs-user' ></i>
            </div>

            <div class="input-box">   
                <input type="password" name="password"  placeholder="Enter Password"  class=".wrapper .btn" required><br><br><br>
                <i class='bx bxs-lock-alt'></i>
            </div>

                <input type="submit" name="submit" value="Login" class="btn">
                <br><br>
            </form>
            <!-- login form ends here -->

            <p class="text-center">Create By - <a href="www.sivagurunathan.com">sivagurunathan</a></p>
        </div>

    </body>
</html>

<?php

    //check whether the submit button is clicked or not
    if(isset($_POST['submit']))
    {
        //process for Login
        //1. Get the Data from Login Form
        $username = $_POST['username'];
        $password = md5($_POST['password']);

        //2. sql to check whether the user with username and password exits or not
        $sql = "SELECT * FROM table_admin WHERE username='$username' AND password='$password'";

        //3. Execute the query
        $res = mysqli_query($conn, $sql);

        //4. Count rows to check whether the user exits or not
        $count = mysqli_num_rows($res);

        if($count==1)
        {
            //user available and login success
            $_SESSION['login'] = "<div class='success'>Login successful.</div>";
            $_SESSION['user'] = $username; //To check whether the user is logged in or not and logout will unset it

            //REdirect to HOME Page/Dashboard
            header('location:'.SITEURL.'admin/');
        }
        else
        {
            //User not Available and Login Fail
            $_SESSION['login'] = "<div class='error text-center'>Username or password did not match.</div>";
            //REdirect to HOME Page/Dashboard
            header('location:'.SITEURL.'admin/login.php');
        }
    }

?>