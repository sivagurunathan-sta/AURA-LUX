<?php

use function PHPSTORM_META\map;

 include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>MANAGE MEDICIAN</h1>

        <br><br>

        <?php
            if(isset($_SESSION['upload']))
            {
                echo $_SESSION['upload'];
                unset($_SESSION['upload']);
            }
        ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <table class="tbl-30">

                <tr>
                    <td>Title: </td>
                    <td>
                        <input type="text" name="title" placeholder="Title of the Food">
                    </td>
                </tr>
                
                <tr>
                    <td>Description: </td>
                    <td>
                        <textarea name="description" cols="30" rows="5" placeholder="Description of the food."></textarea>
                    </td>
                </tr>

                <tr>
                    <td>Price: </td>
                    <td>
                        <input type="number" name="price">
                    </td>
                </tr>

                <tr>
                    <td>Select Image: </td>
                    <td>
                        <input type="file" name="image">
                    </td>
                </tr>

                <tr>
                    <td>Category: </td>
                    <td>
                        <select name="category">

                            <?php 
                                //create php code to display categories from the database
                                //1. Create SQL to get all active categories from database
                                $sql = "SELECT * FROM table_category WHERE active='Yes'";

                                //execute query
                                $res = mysqli_query($conn, $sql);

                                //count Rows to check whether we have categories or not
                                $count = mysqli_num_rows($res);

                                //if count is greater than zero, we have categories we dont have categories
                                if($count>0)
                                {
                                    //we have categories
                                    while($row=mysqli_fetch_assoc($res))
                                    {
                                        //get the details of categories
                                        $id = $row['id'];
                                        $title = $row['title'];

                                        ?>

                                        <option value="<?php echo $id; ?>"><?php echo $title; ?></option>

                                        <?php
                                    }
                                }
                                else
                                {
                                    //we do not have category
                                    ?>
                                    <option value="0"> No Category Found</option>
                                    <?php
                                }

                                //2. Display on database
                            ?>

                        </select>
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
                    <td>Dose_days: </td>
                    <td>
                        <input type="number" name="dose_days">
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Add Medician" class="btn-second">
                    </td>
                </tr> 

            </table>
        </form>

        <?php
            
            //check whether the button is selected or not
            if(isset($_POST['submit']))
            {
                //Add the food in the database
                //echo "click";

                //1. Get the data from form
                $title = $_POST['title'];
                $description = $_POST['description'];
                $price = $_POST['price'];
                $category = $_POST['category'];
                $dose_days = $_POST['dose_days'];

                //check whether radiobutton for featured and active are checked or not
                if(isset($_POST['featured']))
                {
                    $featured = $_POST['featured'];
                }
                else
                {
                    $featured = "No";//Setting the default value
                }

                if(isset($_POST['active']))
                {
                    $active = $_POST['active'];
                }
                else
                {
                    $active = "No"; //setting default value
                }

                //2. upload the image if selected
                //check whether the select image is clicked or not and upload the image only if the image is selected
                if(isset($_FILES['image']['name']))
                {
                    //Get the details of the selected image
                    $image_name = $_FILES['image']['name'];

                    //check whether the image is selected or not and upload Image only if selected
                    if($image_name!="")
                    {
                        // Image is selected
                        //A. Rearange the image
                        //Get the extension of selected Image (jgp, png, gif, etc.) "sivagurunathan.jpg" sivagurunathan.jpg
                        $ext = end(explode('.', $image_name));

                        // create new name for image
                        $image_name = "Medician-Name-".rand(0000,9999).".".$ext; //New Image Name May Be "Food-Name-657.jpg"

                        //B. upload the image
                        //Get the src path and destination path

                        // SOurce path is the current location of the image
                        $src = $_FILES['image']['tmp_name'];

                        //Destination path for the image to be upload
                        $dst = "../images/medician/".$image_name;

                        //Finally upload the food image
                        $upload = move_uploaded_file($src, $dst);

                        //check whether image uploaded of not
                        if($upload==false)
                        {
                            //Failed to upload the image
                            //Redirect to add food page with error message
                            $_SESSION['upload'] = "<div class='error'>Failed to upload Image.</div>";
                            header('location:'.SITEURL.'admin/add-medician.php');
                            //stop the process
                            die();
                        }
                    }
                }
                else
                {
                    $image_name = ""; //Setting Defaults value as blank
                }

                //3. Insert Into database

                //Create a sql query to save or Add food
                //for numerical we do not need to pass value inside quotes '' but for string value it is compulsory to add quotes ''
                $sql2 = "INSERT INTO table_medicine SET
                    title = '$title',
                    description = '$description',
                    price = $price,
                    image_name = '$image_name',
                    category_id = $category,
                    featured = '$featured',
                    active = '$active',
                    dose_days = '$dose_days'
                ";

                //Execute the query
                $res2 = mysqli_query($conn, $sql2);
                //check whether data inserted or not
                //4. Redirect with message to manage food page

                if($res2 == true)
                {
                    //Data inserted Successfully
                    $_SESSION['add'] = "<div class='success'>Medician added successfully.</div>";
                    header('location:'.SITEURL.'admin/manage-medician.php');
                }
                else
                {
                    //Data inserted Successfully
                    $_SESSION['add'] = "<div class='error'>Failed To Add Medician.</div>";
                    header('location:'.SITEURL.'admin/manage-medician.php');
                }

                
            }
        ?>
    </div>
</div>

<?php include('partials/footer.php'); ?>