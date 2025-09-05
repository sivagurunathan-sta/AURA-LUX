<?php include('partials/menu.php'); ?>

    <div class="main-content">
        <div class="Wrapper">
            <h1>ADD CATEGORY</h1>

            <br><br>

            <?php

                if(isset($_SESSION['add'])) //checking whether the session is set of not
                {
                    echo $_SESSION['add']; //display session message
                    unset($_SESSION['add']); //removing session message 
                }

                if(isset($_SESSION['upload'])) //checking whether the session is set of not
                {
                    echo $_SESSION['upload']; //display session message
                    unset($_SESSION['upload']); //removing session message 
                }


            ?>

            <br><br>

            <!-- Add category form starts -->
            <form action="" method="POST" enctype="multipart/form-data">

                <table class="tbl-30">
                    <tr>
                        <td>Title: </td>
                        <td>
                            <input type="text" name="title" placeholder="Category Title">
                        </td>
                    </tr>

                    <tr>
                        <td>Select Image: </td>
                        <td>
                            <input type="file" name="image">
                        </td>
                    </tr>

                    <tr>
                        <td>Featured: </td>
                        <td>
                            <input type="radio" name="featured" value="Yes"> Yes
                            <input type="radio" name="featured" value="No"> NO
                        </td>
                    </tr>

                    <tr>
                        <td>Active: </td>
                        <td>
                            <input type="radio" name="active" value="Yes"> Yes
                            <input type="radio" name="active" value="No"> NO
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2">
                            <input type="submit" name="submit" value="Add Category" class="btn-second">
                        </td>
                    </tr>   

                </table>

            </form>
            <!-- Add category form ends -->

            <?php

                //check whether the submit button work or not
                if(isset($_POST['submit']))
                {
                    //echo "clicked";

                    //1. get the value from category form
                    $title = $_POST['title'];

                    //for Radio input, we need to check whether the button is selected or not
                    if(isset($_POST['featured']))
                    {
                        //get the value from form
                        $featured = $_POST['featured'];
                    }
                    else
                    {
                        //Set the default the value
                        $featured = "No";
                    }

                    if(isset($_POST['active']))
                    {
                        $active = $_POST['active'];
                    }
                    else
                    {
                        $active = "No";
                    }

                    //check whether the image is selected or not and set the value for image name accordingly
                    //print_r($_FILES['image']);

                    //die();//break the code here

                    if(isset($_FILES['image']['name']))
                    {
                        //upload the image
                        //To upload image we need image name, source path and destination path 
                        $image_name = $_FILES['image']['name'];

                        //upload image only if image is selected
                        if($image_name != "")
                        {

                            //Auto Rename our Image
                            //Get the Extension of our image (jpg, png, gif, etc) e.g "special.medician1.jpg"
                            $ext = end(explode('.', $image_name));
 
                            //Rename The Image
                            $image_name = "Medician_Category_".rand(000, 999).'.'.$ext; // e.g Medician_Category_834.jpg
                        

                            $source_path = $_FILES['image']['tmp_name'];

                            $destination_path = "../images/category/".$image_name;

                            //finally Upload image
                            $upload= move_uploaded_file($source_path, $destination_path);

                            //check whether the image is uploaded or not
                            //And if the image is not upload then we will stop the process and rediect with error message
                            if($upload==false)
                            {
                               //Set message
                               $_SESSION['upload'] = "<div class='error'>Failed to upload Image. </div>";
                               //Redirect to add Category Page
                               header('location:'.SITEURL.'admin/add-category.php');
                               //Stop the process
                               die();
                            }

                        }
                    }
                    else
                    {
                        //Dont upload Image and set the image_name value as blank
                        $image_name="";
                    }

                    //2. Create SQL Query to insert category into database
                    $sql = "INSERT INTO table_category SET
                        title='$title',
                        image_name='$image_name',
                        featured='$featured',
                        active='$active'
                    ";

                    //3. Execute the query and Save in database
                    $res = mysqli_query($conn, $sql);

                    //4. check whether the query executed or not and data added or not
                    if($res==true)
                    {
                        //query EXecuted and category Added
                        $_SESSION['add'] = "<div class='success'>Category Added Successfully.</div>";
                        //Redirected Page to category Page
                        header("location:".SITEURL.'admin/manage-category.php');
                    }
                    else
                    {
                        //failed to category Added
                        $_SESSION['add'] = "<div class='error'> Failed To Category Added.</div>";
                        //Redirected Page to category Page
                        header("location:".SITEURL.'admin/add-category.php');
                    }

                }
            ?>

        </div>
    </div>

<?php include('partials/footer.php'); ?>
