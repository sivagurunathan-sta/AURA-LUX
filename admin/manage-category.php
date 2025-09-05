<?php include('partials/menu.php'); ?>

        <!-- Main Content Section Starts -->
        <div class="main-content">
            <div class="Wrapper">
                <h1>MANAGE CATEGORY</h1>

                <br><br>

                <?php

                if(isset($_SESSION['add'])) //checking whether the session is set of not
                {
                    echo $_SESSION['add']; //display session message
                    unset($_SESSION['add']); //removing session message 
                }

                if(isset($_SESSION['remove'])) //checking whether the session is set of not
                {
                    echo $_SESSION['remove']; //display session message
                    unset($_SESSION['remove']); //removing session message 
                }

                if(isset($_SESSION['delete'])) //checking whether the session is set of not
                {
                    echo $_SESSION['delete']; //display session message
                    unset($_SESSION['delete']); //removing session message 
                }

                if(isset($_SESSION['no-category-found'])) //checking whether the session is set of not
                {
                    echo $_SESSION['no-category-found']; //display session message
                    unset($_SESSION['no-category-found']); //removing session message 
                }

                if(isset($_SESSION['update'])) //checking whether the session is set of not
                {
                    echo $_SESSION['update']; //display session message
                    unset($_SESSION['update']); //removing session message 
                }

                if(isset($_SESSION['upload'])) //checking whether the session is set of not
                {
                    echo $_SESSION['upload']; //display session message
                    unset($_SESSION['upload']); //removing session message 
                }

                if(isset($_SESSION['failed-remove'])) //checking whether the session is set of not
                {
                    echo $_SESSION['failed-remove']; //display session message
                    unset($_SESSION['failed-remove']); //removing session message 
                }

                
                ?>
                <br><br>

                <!-- button to add admin -->
                <a href="<?php echo SITEURL; ?>admin/add-category.php" class="btn-primary">Add Category</a>

                <br><br>

                <table class="tbl-full">
                    <tr>
                        <th>S.N</th>
                        <th>Title</th>
                        <th>Image</th>
                        <th>Featured</th>
                        <th>Active</th>
                        <th>Actions</th>
                    </tr>

                    <?php
                       
                        //Query to get all category from database
                        $sql = "SELECT * FROM table_category";

                        //Execute Query
                        $res = mysqli_query($conn, $sql);

                        //Count Rows
                        $count = mysqli_num_rows($res);

                        //Create Serial Number Variable and assign value as 1
                        $sn=1;

                        //Check whether we have data in a database or not
                        if($count>0)
                        {
                            //we have data in database
                            //get the data and display
                            while($row=mysqli_fetch_assoc($res))
                            {
                                $id = $row['id'];
                                $title = $row['title'];
                                $image_name = $row['image_name'];
                                $featured = $row['featured'];
                                $active = $row['active'];

                             ?>

                                <tr>
                                   <td><?php echo $sn++; ?></td>
                                   <td><?php echo $title; ?></td>

                                   <td>

                                       <?php
                                            //Check whether the image is available or not
                                            if($image_name!="")
                                            {
                                                //Display the image
                                                ?>

                                                   <img src="<?php echo SITEURL; ?>images/category/<?php echo $image_name; ?>" width="100px">

                                                <?php
                                            }
                                            else
                                            {
                                                //Display the Message
                                                echo "<div class='error'>Image not Added.</div>";
                                            }
                                       ?>

                                   </td>

                                   <td><?php echo $featured; ?></td>
                                   <td><?php echo $active; ?></td>
                                   <td>
                                       <a href="<?php echo SITEURL; ?>admin/update-category.php?id=<?php echo $id; ?>" class="btn-second">UPDATE CATEGORY</a>
                                       <a href="<?php echo SITEURL; ?>admin/delete-category.php?id=<?php echo $id; ?>&image_name=<?php echo $image_name; ?>" class="btn-third">DELETE CATEGORY</a>
                                    </td>
                                </tr>

                             <?php

                            }
                        }
                        else
                        {
                            //we do not have 
                            //we will display the message inside table
                            ?>

                            <tr>
                                <td colspan="6"><div class="error">No Category Added.</div></td>
                            </tr>

                            <?php
                        }

                    ?>


                </table>

            </div>
        </div>
        <!-- Main Content Section Ends  -->
<?php include('partials/footer.php'); ?>