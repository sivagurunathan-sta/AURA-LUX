
<?php include('partials/menu.php'); ?>

        <!-- Main Content Section Starts -->
        <div class="main-content">
            <div class="Wrapper">
                <h1>DASHBOARD</h1>
                <br><br>

                <?php
                if(isset($_SESSION['login']))
                {
                    echo $_SESSION['login'];
                    unset($_SESSION['login']);
                }
                ?>
                <br><br>

                <div class="col-4 text-center">

                    <?php
                        //sql query
                        $sql = "SELECT * FROM table_category";
                        //Execute Query
                        $res = mysqli_query($conn, $sql);
                        //Count Rows
                        $count = mysqli_num_rows($res);
                    ?>
                    <h1><?php echo $count; ?></h1>
                    <br>
                    CATEGORIES
                </div>

                <div class="col-4 text-center">
                    <?php
                        //sql query
                        $sql2 = "SELECT * FROM table_medicine";
                        //Execute Query
                        $res2 = mysqli_query($conn, $sql2);
                        //Count Rows
                        $count2 = mysqli_num_rows($res2);
                    ?>
                    <h1><?php echo $count2; ?></h1>
                    <br>
                    MEDICIAN
                </div>

                <div class="col-4 text-center">
                    <?php
                        //sql query
                        $sql3 = "SELECT * FROM table_order";
                        //Execute Query
                        $res3 = mysqli_query($conn, $sql3);
                        //Count Rows
                        $count3 = mysqli_num_rows($res3);
                    ?>
                    <h1><?php echo $count3; ?></h1>
                    <br>
                    TABLE ORDERS
                </div>

                <div class="col-4 text-center">
                    
                    <?php
                        //Create sql query to get total revenue generated
                        //Aggregate Function in sql
                        $sql4 = "SELECT SUM(total) AS Total FROM table_order";

                        //Execute Query
                        $res4 = mysqli_query($conn, $sql4);

                        //Count Rows
                        $row4 = mysqli_fetch_assoc($res4);

                        //Get the Total Revenue
                        $total_revenue = $row4['Total'];

                    ?>

                    <h1>$<?php echo $total_revenue; ?></h1>
                    <br>
                    REVENUE GENERATED
                </div>

                <div class="clearfix"></div>

            </div>
        </div>
        <!-- Main Content Section Ends  -->

<?php include('partials/footer.php'); ?>