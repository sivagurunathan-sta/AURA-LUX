<?php include('partials/menu.php'); ?>
<div class="main-content">
    <div class="Wrapper">
        <h1>UPDATE ORDER</h1>
        <br><br>
        
        <?php
                    // error_reporting(E_ALL);
                    if(isset($_SESSION['update']))
                    {
                        echo $_SESSION['update'];
                        unset($_SESSION['update']);
                    }
                ?>

            <?php
                
                //Check whether id is set or not
                if(isset($_GET['id']))
                {
                    //Get the order Details
                    $id=$_GET['id'];

                    //Get all details based on this id
                    //sql query to get the order details
                    $sql = "SELECT * FROM table_order WHERE id=$id";

                    //Execute query
                    $res = mysqli_query($conn, $sql);

                    //count Rows
                    $count = mysqli_num_rows($res);

                    if($count==1)
                    {
                        //Details Available
                        $row=mysqli_fetch_assoc($res);

                        $food = $row['food'];
                        $price = $row['price'];
                        $qty = $row['qty'];
                        $status = $row['status'];
                        $customer_name = $row['customer_name'];
                        $customer_contact = $row['customer_contact'];
                        $customer_email = $row['customer_email'];
                        $customer_address = $row['customer_address'];

                    }
                    else
                    {
                        //Details not available
                        //Redirect to manage order
                        header('location:'.SITEURL.'admin/manage-order.php');
                    }
                }
                else
                {
                    //Redirect to manage order page
                    header('location:'.SITEURL.'admin/manage-order.php');
                }
            ?>

            <form method="post" class="tbl-30">

                <table class="tbl-30">
                    <tr>
                        <td>Medician Name</td>
                        <td>
                            <b><?php echo $food; ?><b>
                        </td>
                    </tr>

                    <tr>
                        <td>Price</td>
                        <td>
                           <b> $ <?php echo $price; ?><b>
                        </td>
                    </tr>

                    <tr>
                        <td>Qty</td>
                        <td>
                            <input type="number" name="qty" value="<?php echo $qty; ?>">
                        </td>
                    </tr>

                    <tr>
                        <td>Status</td>
                        <td>
                            <select name="status">
                                <option <?php if($status=="Ordered"){echo "selected";} ?> value="Ordered">Ordered</option>
                                <option <?php if($status=="On delivery"){echo "selected";} ?> value="On delivery">On delivery</option>
                                <option <?php if($status=="Delivered"){echo "selected";} ?> value="Delivered">Delivered</option>
                                <option <?php if($status=="Cancelled"){echo "selected";} ?> value="Cancelled">Cancelled</option>
                            </select>
                        </td>
                    </tr>

                    <tr>
                        <td>customer Name: </td>
                        <td>
                            <input type="text" name="customer_name" value="<?php echo $customer_name; ?>">
                        </td>
                    </tr>

                    <tr>
                        <td>customer contact: </td>
                        <td>
                            <input type="text" name="customer_contact" value="<?php echo $customer_contact; ?>">
                        </td>
                    </tr>

                    <tr>
                        <td>customer email: </td>
                        <td>
                            <input type="text" name="customer_email" value="<?php echo $customer_email; ?>">
                        </td>
                    </tr>

                    <tr>
                        <td>customer address: </td>
                        <td>
                            <textarea name="customer_address" cols="30" rows="5"><?php echo $customer_address; ?></textarea>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2">
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                            <input type="hidden" name="price" value="<?php echo $price; ?>">

                            <input type="submit" name="submit" value="Update Order" class="btn-second">
                        </td>
                    </tr>

                </table>
            </form>

            <?php
                if(isset($_POST['submit']))
                {
            
                    //Get all the value from form

                    $id = $_POST['id'];
                    $price = $_POST['price'];
                    $qty = $_POST['qty'];

                    $total = $price * $qty;

                    $status = $_POST['status'];

                    $customer_name = $_POST['customer_name'];
                    $customer_contact = $_POST['customer_contact'];
                    $customer_email = $_POST['customer_email'];
                    $customer_address = $_POST['customer_address'];

                    //Update the value
                    $sql2 = "UPDATE table_order SET
                        qty = $qty,
                        total = $total,
                        status = '$status',
                        customer_name = '$customer_name',
                        customer_contact = '$customer_contact',
                        customer_email = '$customer_email',
                        customer_address = '$customer_address'
                        WHERE id=$id
                    ";

                    //Execute the query
                    $res2 = mysqli_query($conn, $sql2);

                    //check whether update or not
                    //And Redirect to manage order with message
                    if($res2==true)
                    {
                        //Updated
                        $_SESSION['update'] = "<div class='success'>Ordered Successfully.</div>";
                        header('location:'.SITEURL.'admin/manage-order.php');
                    }
                    else
                    {
                        //Failed to update
                        $_SESSION['update'] = "<div class='error'>Failed to update.</div>";
                        header('location:'.SITEURL.'admin/manage-order.php');
                    }

                    
                }
            ?>

    </div>
</div>

<?php include('partials/footer.php'); ?>