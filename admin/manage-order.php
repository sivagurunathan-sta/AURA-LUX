<?php include('partials/menu.php'); ?>

        <!-- Main Content Section starts -->
        <div class="main-content">
            <div class="wrapper">
                <h1>MANAGE ORDER</h1>

                <br><br>

                

                <br><br>

                <table class="tbl-full">
                    <tr>
                        <th>S.N</th>
                        <th>medician</th>
                        <th>price</th>
                        <th>qty</th>
                        <th>total</th>
                        <th>order date</th>
                        <th>status</th>
                        <th>customer name</th>
                        <th>contact</th>
                        <th>email</th>
                        <th>address</th>
                        <th>action</th>

                        
                    </tr>

                    <?php
                        //Get all the orders from database
                        $sql = "SELECT * FROM table_order ORDER BY id DESC";//display the latest order first
                        //Execute query
                        $res = mysqli_query($conn, $sql);
                        //COunt the rows
                        $count = mysqli_num_rows($res);

                        $sn = 1; //create a serial Number and start the initial

                        if($count>0)
                        {
                            //Order Available
                            while($row=mysqli_fetch_assoc($res))
                            {
                                $id = $row['id'];
                                $food = $row['food'];
                                $price = $row['price'];
                                $qty = $row['qty'];
                                $total = $row['total'];
                                $order_date = $row['order_date'];
                                $status = $row['status'];
                                $customer_name = $row['customer_name'];
                                $customer_contact = $row['customer_contact'];
                                $customer_email = $row['customer_email'];
                                $customer_address = $row['customer_address'];

                                ?>

                                 <tr>
                                    <td><?php echo $sn++; ?></td>
                                    <td><?php echo $food; ?></td>
                                    <td><?php echo $price; ?></td>
                                    <td><?php echo $qty; ?></td>
                                    <td><?php echo $total; ?></td>
                                    <td><?php echo $order_date; ?></td>
                                    <td><?php echo $status; ?></td>
                                    <td><?php echo $customer_name; ?></td>
                                    <td><?php echo $customer_contact; ?></td>
                                    <td><?php echo $customer_email; ?></td>
                                    <td><?php echo $customer_address; ?></td>
                                    <td>
                                       <a href="<?php echo SITEURL; ?>admin/update-order.php?id=<?php echo $id; ?>" class="btn-second">UPDATE ORDER</a>
                                    </td>
                                    </tr>

                    
                                <?php
                            }
                        }
                        else
                        {
                            //order not available
                            echo "<tr><td colspan='12' class='error'>Orders not Available</td></tr>";
                        }
                        
                    ?>

                    
                </table>
            </div>

        </div>

<?php include('partials/footer.php'); ?>