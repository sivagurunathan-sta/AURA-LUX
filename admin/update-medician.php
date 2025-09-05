<?php include('partials/menu.php'); ?>
<?php
// error_reporting(E_ALL);
    //check whether id is set or not
    if(isset($_GET['id']))
    {
        //Get all tlhe details
        $id = $_GET['id'];

        //SQL Query to get the selected Food
        $sql2 = "SELECT * FROM table_medicine WHERE id=$id";

        //execute the query
        $res2 = mysqli_query($conn, $sql2);

        //Get the value based on query executed
        $row2 = mysqli_fetch_assoc($res2);

        //Get the individual values of selected Medician
        $title = $row2['title'];
        $description = $row2['description'];
        $price = $row2['price'];
        $current_image = $row2['image_name'];
        $current_category = $row2['category_id'];
        $featured =$row2['featured'];
        $active =$row2['active'];
        $dose_days = $row2['dose_days'];

    }
    else
    {
        //redirect to manage medician
        header('location:'.SITEURL.'admin/manage-medician.php');
    }
?>

        <!-- Main Content Section starts -->
        <div class="main-content">
            <div class="wrapper">
                <h1>UPDATE MEDICIAN</h1>

                <br><br>

                <form action="" method="POST" enctype="multipart/form-data">

                <table class="tbl-30">

                    <tr>
                        <td>Title: </td>
                        <td>
                            <input type="text" name="title" value="<?php echo $title; ?>">
                        </td>
                    </tr>

                    <tr>
                        <td>Description: </td>
                        <td>
                            <textarea name="description" cols="30" rows="5"><?php echo $description; ?></textarea>
                        </td>
                    </tr>

                    <tr>
                        <td>Price: </td>
                        <td>
                            <input type="number" name="price" value="<?php echo $price; ?>">
                        </td>
                    </tr>

                    <tr>
                        <td>Current Image: </td>
                        <td>
                            <?php
                                if($current_image == "")
                                {
                                    //Image not available
                                    echo "<div class='error'>Image not Available.</div>";
                                }
                                else
                                {
                                    //Image Available
                                    ?>
                                    <img src="<?php echo SITEURL; ?>images/medician/<?php echo $current_image; ?>" width="150px">
                                    <?php
                                }
                            ?>
                        </td>
                    </tr>

                    <tr>
                        <td>Select New Image: </td>
                        <td>
                            <input type="file" name="image">
                        </td>
                    </tr>

                    <tr>
                        <td>Category: </td>
                        <td>
                            <select name="category">
                                <?php
                                    //Query to Get active categories
                                    $sql = "SELECT * FROM table_category WHERE active='Yes'";
                                    //Execute the query
                                    $res = mysqli_query($conn, $sql);
                                    //count Rows
                                    $count = mysqli_num_rows($res);

                                    //check whether category available or not
                                    if($count>0)
                                    {
                                        //categories available
                                        while($row=mysqli_fetch_assoc($res))
                                        {
                                            $category_title = $row['title'];
                                            $category_id = $row['id'];

                                            //echo "<option value='$category_id'>$category_title</option>";

                                            ?>
                                            <option <?php if($current_category==$category_id){echo "selected";} ?> value="<?php echo $category_id; ?>"><?php echo $category_title; ?></option>
                                            <?php
                                        }
                                    }
                                    else
                                    {
                                        //categories not available
                                        echo "<option value='0'>Category not available.</option>";
                                    }
                                ?>
                                <option value="0">Test Category</option>
                            </select>
                        </td>
                    </tr>

                    <tr>
                        <td>Featured: </td>
                        <td>
                            <input <?php if($featured=="Yes") {echo "checked";} ?> type="radio" name="featured" value="Yes"> Yes
                            <input <?php if($featured=="No") {echo "checked";} ?> type="radio" name="featured" value="No"> No
                        </td>
                    </tr>

                    <tr>
                        <td>Active: </td>
                        <td>
                            <input <?php if($active=="Yes") {echo "checked";} ?> type="radio" name="active" value="Yes"> Yes
                            <input <?php if($active=="No") {echo "checked";} ?> type="radio" name="active" value="No"> No
                        </td>
                    </tr>

                    <tr>
                        <td>dose_days: </td>
                        <td>
                            <input type="number" name="dose_days" value="<?php echo $dose_days; ?>">
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                            <input type="hidden" name="current_image" value="<?php echo $current_image; ?>">

                            <input type="submit" name="submit" value="Update Medician" class="btn-second">
                        </td>
                    </tr>

                </table>
                </form>

                <?php
                    if(isset($_POST['submit']))
                    {
                        //echo "Button clix";

                        //1. Get all the details from the form
                        $id = $_POST['id'];
                        $title = $_POST['title'];
                        $description = $_POST['description'];
                        $price = $_POST['price'];
                        $current_image = $_POST['current_image'];
                        $category = $_POST['category'];

                        $featured = $_POST['featured'];
                        $active = $_POST['active'];
                        $dose_days = $_POST['dose_days'];

                        //2. upload the image if selected

                        //check whether upload button is clicked or not

                        if(isset($_FILES['image']['name']))
                        {
                            //upload Button clicked
                            $image_name = $_FILES['image']['name'];//new Image Name

                            //check whether the files is available or not
                            if($image_name!="")
                            {
                                //Image is available
                                //A. Uploading New Image

                                //Rename the image
                                $ext = end(explode('.', $image_name)); //Get the extension of the image

                                $image_name = "Medician-Name-".rand(0000, 9999).'.'.$ext; //this will be renamed image

                                //Get the Source path and destination path
                                $src_path = $_FILES['image']['tmp_name'];//SOurce Path
                                $dest_path = "../images/medician/".$image_name;//Destination Path

                                //Upload the image
                                $upload = move_uploaded_file($src_path, $dest_path);

                                /// check whether the image is upload or not
                                if($upload==false)
                                {
                                    //Failed to upload
                                    $_SESSION['upload'] = "<div class='error'>Failed to upload new Image.</div>";
                                    //Redirect to manage Food
                                    header('location:'.SITEURL.'admin/manage-medician.php');
                                    //Stop the process
                                    die();
                                }

                                //3. Remove the image if new image is uploaded and current image exits
                                //B. Remove current Image if Available
                                if($current_image!="")
                                {
                                    //Current Image is Available
                                    //Remove the image
                                    $remove_path = "../images/medician/".$current_image;

                                    $remove = unlink($remove_path);

                                    //check whether the image is removed or not
                                    if($remove==false)
                                    {
                                        //Failed to remove current image
                                        $_SESSION['remove-failed'] = "<div class='error'>Failed to remove Image.</div>";
                                        //Redirect to manage Food
                                        header('location:'.SITEURL.'admin/manage-medician.php');
                                        //Stop the process
                                        die();
                                    }
                                }
                            }
                            else
                            {
                                $image_name = $current_image;//Defauld image when Image is not selected
                            }
                        }
                        else
                        {
                            $image_name = $current_image;//Defalut image when Button is not clicked
                        }

                        //4. update the food in database
                        $sql3 = "UPDATE table_medicine SET
                            title = '$title',
                            description = '$description',
                            price = $price,
                            image_name = '$image_name',
                            category_id = $category,
                            featured = '$featured',
                            active = '$active',
                            dose_days = '$dose_days'
                            WHERE id=$id
                        ";

                        //Execute the sql Query
                        $res3 = mysqli_query($conn, $sql3);

                        //Redirect to manage Food with session message
                        if($res3==true)
                        {
                            //Query Executed and food updated
                            $_SESSION['update'] = "<div class='success'>medician updated Successfully.</div>";
                            echo "<meta http-equiv='refresh' content='0, url=manage-medician.php'>";
                        }
                        else
                        {
                            //Failed to update food
                            $_SESSION['update'] = "<div class='error'>Failed To Update medician.</div>";
                            header('location:'.SITEURL.'admin/manage-medician.php');
                        }


                    }
                ?>
            </div>
        </div>

<?php include('partials/footer.php'); ?>