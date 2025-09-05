<?php

    //Include constands.php file here
    include('../config/constants.php');

    //1. get the ID admin to be deleted
    $id = $_GET['id'];

    //2. create sql query to delete admin
    $sql = "DELETE FROM table_admin WHERE id=$id";

    //Execute the query
    $res = mysqli_query($conn, $sql);

    // check whether the query executed successfully or not
    if($res==true)
    {
        //query executed successfully and admin deleted
        //echo "Admin Deleted";
        //Create Session variable to display message
        $_SESSION['delete'] = "<div class='success'>Admin Delete Successfully.</div>";
        //Redirect to manage admin page
        header('location:'.SITEURL.'admin/manage-admin.php');
    }
    else
    {
        //Failed to Delete Admin
        //echo "Failed to delete admin";
        $_SESSION['delete'] = "<div class='error'>Failed to delete admin. TRY AGAIN LETER.</div>";
        header('location:'.SITEURL.'admin/manage-admin.php');
    }

    //3. redirect to manage admin page with message (success/error)
?>