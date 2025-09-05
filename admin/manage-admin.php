<?php include('partials/menu.php'); ?>


        <!-- Main Content Section Starts -->
        <div class="main-content">
            <div class="Wrapper">
                <h1>MANAGE ADMIN</h1>

                <br><br>

                <?php
                    if(isset($_SESSION['add']))
                    {
                        echo $_SESSION['add']; //display session message
                        unset($_SESSION['add']); //removing session message 
                    } 

                    if(isset($_SESSION['delete']))
                    {
                        echo $_SESSION['delete'];
                        unset($_SESSION['delete']);
                    }

                    if(isset($_SESSION['update']))
                    {
                        echo $_SESSION['update'];
                        unset($_SESSION['update']);
                    }

                    if(isset($_SESSION['user-not-found']))
                    {
                        echo $_SESSION['user-not-found'];
                        unset($_SESSION['user-not-found']);
                    }

                    if(isset($_SESSION['pwd-not-found']))
                    {
                        echo $_SESSION['pwd-not-found'];
                        unset($_SESSION['pwd-not-found']);
                    }

                    if(isset($_SESSION['change-pwd']))
                    {
                        echo $_SESSION['change-pwd'];
                        unset($_SESSION['change-pwd']);
                    }

                ?>

                <br><br><br>

                <!-- button to add admin -->
                <a href="add-admin.php" class="btn-primary">Add Admin</a>

                <br><br>

                <table class="tbl-full">
                    <tr>
                        <th>S.N</th>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Action</th>
                    </tr>

                    <?php
                        //query to get all admin
                        $sql = "SELECT * FROM table_admin";
                        //Execute the query
                        $res = mysqli_query($conn, $sql);

                        //check whether the query is executed of not
                        if($res==TRUE)
                        {
                            // COUNT ROWS TO CHECK WHETHER WE HAVE DATA IN DATABASE OR NOT
                            $rows = mysqli_num_rows($res); // Function to get all the rows in database

                            $sn=1; //create a variable and assign the value

                            //check the num of rows
                            if($rows>0)
                            {
                                while($rows=mysqli_fetch_assoc($res))
                                {
                                    //using while loop to get all the data from database
                                    //And while loop will run as long as we have data in database

                                    //Get individual Data
                                    $id=$rows['id'];
                                    $full_name=$rows['full_name'];
                                    $username=$rows['username'];

                                    //display the value in our table
                                    ?>

                                    <tr>
                                        <td><?php echo $sn++; ?>. </td>
                                        <td><?php echo $full_name; ?></td>
                                        <td><?php echo $username; ?></td>
                                        <td>
                                           <a href="<?php echo SITEURL; ?>admin/update-password.php?id=<?php echo $id; ?>" class="btn-primary">Change Password</a>
                                           <a href="<?php echo SITEURL; ?>admin/update-admin.php?id=<?php echo $id; ?>" class="btn-second">UPDATE ADMIN</a>
                                           <a href="<?php echo SITEURL; ?>admin/delete-admin.php?id=<?php echo $id; ?>" class="btn-third">DELETE ADMIN</a>
                                        </td>
                                    </tr>

                                    <?php
                                }

                            }
                            else
                            {
                                //we dont have a data in database
                            }

                        }
                    ?>

                    

                </table>

            </div>
        </div>
        <!-- Main Content Section Ends  -->
<?php include('partials/footer.php'); ?>