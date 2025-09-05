<?php include('partials/menu.php'); ?>

        <!-- Main Content Section Starts -->
        <div class="main-content">
            <div class="Wrapper">
                <h1>UPDATE CATEGORY</h1>

                <br><br>

                <?php
                    
                    //check whether the id is set or not
                    if(isset($_GET['id']))
                    {
                        //Get the ID and all other details
                        //echo "Getting the data";_
                        $id = $_GET['id'];
                        //create SQL query to get all other details
                        $sql = "SELECT * FROM table_category WHERE id=$id";

                        //Execute the query
                        $res = mysqli_query($conn, $sql);

                        //Count the rows to check whether the id id valid or not
                        $count = mysqli_num_rows($res);

                        if($count==1)
                        {
                            //Get all the data
                            $row = mysqli_fetch_assoc($res);
                            $title = $row['title'];
                            $current_name = $row['image_name'];
                            $current_image = $row['image_name'];
                            $featured = $row['featured'];
                            $active = $row['active'];
                        }
                        else
                        {
                            //redirect to manage category with session message
                            $_SESSION['no-category-found'] = "<div class='error'>Category Not Found.</div>";
                            header('location:'.SITEURL.'admin/manage-category.php');
                        }

                    }
                    else
                    {
                        //redirect to manage Category
                        header('location:'.SITEURL.'admin/manage-category.php');
                    }
                ?>

                

                <form action="" method="POST" enctype="multipart/form-data">
                <table class="tbl-30">
                    <tr>
                        <td>Title: </td>
                        <td>
                           <input type="text" name="title" value="<?php echo $title; ?>">
                        </td>
                    </tr>

                    <tr>
                        <td>Current Image: </td>
                        <td>
                           <?php
                               if($current_name != "")
                               {
                                  //Display the image
                                  ?>
                                  <img src="<?php echo SITEURL; ?>images/category/<?php echo $current_name; ?>" width="150px"> 
                                  <?php
                               }
                               else
                               {
                                   //Display Message
                                   echo "<div class='error'>Image Not Added.</div>";
                               }
                           ?>
                        </td>
                    </tr>

                    <tr>
                        <td>New Image: </td>
                        <td>
                           <input type="file" name="image" value="">
                        </td>
                    </tr>

                    <tr>
                        <td>Featured: </td>
                        <td>
                           <input <?php if($featured=="Yes"){echo "checked";} ?> type="radio" name="featured" value="Yes"> Yes

                           <input <?php if($featured=="No"){echo "checked";} ?> type="radio" name="featured" value="No"> No
                        </td>
                    </tr>

                    <tr>
                        <td>Active: </td>
                        <td>
                           <input <?php if($active=="Yes"){echo "checked";} ?> type="radio" name="active" value="Yes"> Yes

                           <input <?php if($active=="No"){echo "checked";} ?> type="radio" name="active" value="No"> No
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <input type="hidden" name="current_image" value="<?php echo $current_image; ?>">
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                            <input type="submit" name="submit" value="update category" class="btn-second">
                        </td>
                    </tr>

                </table>
                </form>

                <?php
                   
                    if(isset($_POST['submit']))
                    {
                        //echo "clicked";
                        //1. Get all the values from our form
                        $id = $_POST['id'];
                        $title = $_POST['title'];
                        $current_name = $_POST['current_image'];
                        $featured = $_POST['featured'];
                        $active = $_POST['active'];

                        //2. update new image if selected
                        //check whether the image is selected or not
                        if(isset($_FILES['image']['name']))
                        {
                            //Get the Image Details
                            $image_name = $_FILES['image']['name'];

                            //check whether the image is available or not
                            if($image_name != "")
                            {
                                //Image Available
                                //A. upload the new image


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
                                  header('location:'.SITEURL.'admin/manage-category.php');
                                  //Stop the process
                                  die();
                                }

                                //B. Remove the current image
                                if($current_name!="")
                                {
                                    $remove_path = "../images/category/".$current_name;

                                    $remove = unlink($remove_path);

                                    //check whether the image is remove are not
                                    //if failed to remove display message and stop the process
                                    if($remove==false)
                                    {
                                       //Failed to remove the image
                                       $_SESSION['failed-remove'] = "<div class='error'>Failed to remove current Image.</div>";
                                       header('location:'.SITEURL.'admin/manage-category.php');
                                       die();//stop the process
                                    }
                                }
                                
                            }
                            else
                            {
                                $image_name = $current_name;
                            }
                        }
                        else
                        {
                            $image_name = $current_name;
                        }
                        
                        //3. update the database
                        $sql2 = "UPDATE table_category SET
                            title = '$title',
                            image_name = '$image_name',
                            featured = '$featured',
                            active = '$active'
                            WHERE id=$id
                        ";

                        //Execute the query
                        $res2 = mysqli_query($conn, $sql2);

                        //4. Redirect to manage category with message
                        //check whether executed or not
                        if($res2==true)
                        {
                            //category updated
                            $_SESSION['update'] = "<div class='success'>Category Upload Successfully.</div>";
                            header('location:'.SITEURL.'admin/manage-category.php');
                        }
                        else
                        {
                            //failed to update category
                            $_SESSION['update'] = "<div class='error'>Failed To Upload Category.</div>";
                            header('location:'.SITEURL.'admin/manage-category.php');
                        }
                    }
                ?>

            </div>
        </div>
        <!-- Main Content Section Ends  -->
<?php include('partials/footer.php'); ?>