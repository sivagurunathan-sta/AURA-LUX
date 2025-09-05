<?php 
include('partials/menu.php'); 
define('SITEURL', 'http://localhost/child-vaccine/');
?>

        <div class="main-content">
            <div class="Wrapper">
                <h1>ADD ADMIN</h1>

                <br><br>

                <?php
                    if(isset($_SESSION['add'])) //checking whether the session is set of not
                    {
                        echo $_SESSION['add']; //display session message
                        unset($_SESSION['add']); //removing session message 
                    } 
                ?>

                <form action="" method="POST">

                    <table class="tbl-30">
                        <tr>
                           <td>Full Name: </td>
                           <td>
                               <input type="text" name="full_name" placeholder="Enter Your Name">
                           </td>
                        </tr>

                        <tr>
                           <td>User name: </td>
                           <td>
                               <input type="text" name="username" placeholder="Your Username">
                           </td>
                        </tr>

                        <tr>
                           <td>Passkey: </td>
                           <td>
                               <input type="password" name="password" placeholder="Your Password">
                           </td>
                        </tr>

                        <tr>
                            <td colspan="2">
                                <input type="submit" name="submit" value="Add Admin" class="btn-second">
                            </td>
                        </tr>    

                    </table>

                </form>


            </div>
        </div>

<?php include('partials/footer.php'); ?>


<?php
    //Process the value from Form and save it in Database

    //check whether the button is clicked or not

    if(isset($_POST['submit']))
    {
        // Button Clicked
        // echo "button clicked";

        //1. get the data from form
        $full_name = $_POST['full_name'];
        $username = $_POST['username'];
        $password = md5($_POST['password']);//encrpted the password

        //2. SQL Query to save the data into database
        $sql = "INSERT INTO table_admin SET
            full_name='$full_name',
            username='$username',
            password='$password'
        $res = mysqli_query($conn, $sql) or die(mysqli_error($conn));

        //3. Exectute Query and saving data into Database
        $res = mysqli_query($conn, $sql) or die(mysqli_error());

        //4. check whether the (query is executed) data is inserted or not and display approprite message
        if($res==TRUE)
<<<<<<< Tabnine <<<<<<<
        {//-
            //Data Inserted//-
            //echo "Data Inserted";//-
            //create a session variable to display Message//-
            $_SESSION['add'] = "Admin Added Successfully";//-
            //Redirected Page to manage admin//-
            header("location:".SITEURL.'admin/manage-admin.php');//-
        }//-
        //Data Inserted//+
        $_SESSION['add'] = "Admin Added Successfully";//+
        //Redirected Page to manage admin//+
        header("location:".SITEURL.'admin/manage-admin.php');//+
>>>>>>> Tabnine >>>>>>>// {"conversationId":"4d146204-aaf1-4fc2-ab66-73c5bc3009a2","source":"instruct"}
        else
        {
            //Failed to Insert Data
            //echo "failed to insert Data";
            //create a session variable to display Message
            $_SESSION['add'] = "Failed To Add Admin";
            //Redirected Page to add admin
            header("location:".SITEURL.'admin/add-admin.php');
        }

    }
    
?>