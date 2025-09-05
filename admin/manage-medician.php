<?php include('partials/menu.php'); ?>

        <!-- Main Content Section starts -->
        <div class="main-content">
            <div class="wrapper">
                <h1>MANAGE MEDICIAN</h1>

                <br /><br /><br />

                <!-- button to add admin -->
                <a href="<?php echo SITEURL; ?>admin/add-medician.php" class="btn-primary">Add Medician</a>

                <br /><br /><br />

                <?php
                    if(isset($_SESSION['add']))
                    {
                     echo $_SESSION['add'];
                     unset($_SESSION['add']);
                    }

                    if(isset($_SESSION['delete']))
                    {
                     echo $_SESSION['delete'];
                     unset($_SESSION['delete']);
                    }

                    if(isset($_SESSION['upload']))
                    {
                     echo $_SESSION['upload'];
                     unset($_SESSION['upload']);
                    }

                    if(isset($_SESSION['unauthorize']))
                    {
                     echo $_SESSION['unauthorize'];
                     unset($_SESSION['unauthorize']);
                    }

                    if(isset($_SESSION['update']))
                    {
                     echo $_SESSION['update'];
                     unset($_SESSION['update']);
                    }

                ?>

                <table class="tbl-full">
                    <tr>
                        <th>S.N</th>
                        <th>Title</th>
                        <th>Price</th>
                        <th>Image</th>
                        <th>Featured</th>
                        <th>Active</th>
                        <th>Action</th>
                        <th>Dose_days</th>
                    </tr>

                    <?php
                        //Create a Sql Query to get all the food
                        $sql = "SELECT * FROM table_medicine";

                        //Execute the query
                        $res = mysqli_query($conn, $sql);

                        //count Rows to check whether we have foods or not
                        $count = mysqli_num_rows($res);

                        //serial number for the database
                        $sn=1;

                        if($count>0)
                        {
                            //we have food in database
                            //get the foods from database and display
                            while($row=mysqli_fetch_assoc($res))
                            {
                                //get the values from individual columns
                                $id = $row['id'];
                                $title = $row['title'];
                                $price = $row['price'];
                                $image_name = $row['image_name'];
                                $featured = $row['featured'];
                                $active = $row['active'];
                                $dose_days = $row['dose_days'];
                                ?>
                                <tr>
                                  <td><?php echo $sn++; ?>. </td>
                                  <td><?php echo $title; ?></td>
                                  <td>$<?php echo $price; ?></td>
                                  <td>
                                    <?php
                                        //check whether we have image or not
                                        if($image_name=="")
                                        {
                                            //we do not have image, Display Error Message
                                            echo "<div class='error'>Image not added.</div>";
                                        }
                                        else
                                        {
                                            //we have image, Display Image
                                            ?>
                                            <img src="<?php echo SITEURL; ?>images/medician/<?php echo $image_name; ?>" width="100px">
                                            <?php
                                        }
                                    ?>
                                  </td>
                                  <td><?php echo $featured; ?></td>
                                  <td><?php echo $active; ?></td>
                                  <td><?php echo $dose_days; ?></td>
                                  <td>
                                    <a href="<?php echo SITEURL; ?>admin/update-medician.php?id=<?php echo $id; ?>" class="btn-second">UPDATE MEDICIAN</a>
                                    <a href="<?php echo SITEURL; ?>admin/delete-medician.php?id=<?php echo $id; ?>&image_name=<?php echo $image_name; ?>" class="btn-third">DELETE MEDICIAN</a>
                                  </td>
                                </tr>
                                <?php
                            }
                        }
                        else
                        {
                            //Food not Added in database
                            echo "<tr> <td  colspan='7' class='error'> Food not Added yet. </td></tr>";
                        }
                    ?>

                    

                </table>
            </div>

        </div>

<?php include('partials/footer.php'); ?>