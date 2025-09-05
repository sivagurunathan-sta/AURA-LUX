<?php
    //Include Constants page
    include('../config/constants.php');

    //echo "clicked";

    if(isset($_GET['id']) && isset($_GET['image_name'])) //Either use '&&' or 'AND'
    {
        //Process to database
        //echo "Process to Delete";

        //1. GET ID and Image Name
        $id = $_GET['id'];
        $image_name = $_GET['image_name'];

        //2. Remove the Image if Available
        //Check Whether the image is available or not and Delete only if available
        if($image_name != "")
        {
            //It has image and need to remove from folder
            //Get the Image path
            $path = "../images/medician/".$image_name;

            //Remove Image File from Folder
            $remove = unlink($path);

            //check whether the image is removed or not
            if($remove==false)
            {
                //failed to Remove image
                $_SESSION['upload'] = "<div class='error'>Failed to Remove Image File.</div>";
                //REdirect to manage Food
                header('location:'.SITEURL.'admin\manage-medician.php');
                //stop the process of Deleting medician
                die();
            }
        }    

        //3. Delete medician from database
         $sql = "DELETE FROM table_medicine WHERE id=$id";
         //Execute the query
         $res = mysqli_query($conn, $sql);

        //Check whether the query executed or not and set the session message respectively
        //4. REdirect to manage Food with session Message

        if($res==true)
        {
            //Medician deleted
            $_SESSION['delete'] = "<div class='success'>successfully deleted Medician .</div>";
            header('location:'.SITEURL.'admin/manage-medician.php');
        }
        else
        {
            //Medician deleted
            $_SESSION['delete'] = "<div class='error'>Failed to deleted Medician .</div>";
            header('location:'.SITEURL.'admin/manage-medician.php');
        }

    }
    else
    {
        //Redirect to manage the medician page
        //echo "Redirect";
        $_SESSION['unauthorize'] = "<div class='error'>Unathorized Access.</div>";
        header('location:'.SITEURL.'admin/manage-medician.php');
    }
?>