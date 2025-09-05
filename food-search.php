
<?php include("partials-front/menu.php"); ?>

    <!-- Navbar Section Ends Here -->

    <!-- fOOD sEARCH Section Starts Here -->
    <section class="food-search text-center">
        <div class="container">

            <?php
              
                //Get the search keyword
                $search = $_POST['search'];

            ?>
            
            <h2>Medician on Your Search <a href="#" class="text-white"><?php echo $search; ?></a></h2>

        </div>
    </section>
    <!-- fOOD sEARCH Section Ends Here -->



    <!-- fOOD MEnu Section Starts Here -->
    <section class="food-menu">
        <div class="container">
            <h2 class="text-center">Medician Menu</h2>

            <?php
                //Get the Search Keyboard
                $search = $_POST['search'];
                $d1 = date_create("$search");
                $d2 = date_create("now");
                $diff = date_diff($d2, $d1);
                $diffDays = $diff->format("%a");

                //sql query to get foods based on search keyboard
                $sql = "SELECT * FROM  table_medicine WHERE dose_days <= '$diffDays' ORDER by dose_days DESC";

                //Execute the Query
                $res = mysqli_query($conn, $sql);

                //Count Rows
                $count = mysqli_num_rows($res);

                //check whether medician available of not
                if($count>0)
                {
                    //food Availabl
                    while($row=mysqli_fetch_assoc($res))
                    {
                        //Get the details
                        $id = $row['id'];
                        $title = $row['title'];
                        $price = $row['price'];
                        $description = $row['description'];
                        $image_name = $row['image_name'];
                        ?>

                        <div class="food-menu-box">
                         <div class="food-menu-img">
                            <?php
                                // check whether image name is available or not
                                if($image_name=="")
                                {
                                    //Image not Available
                                    echo "<div class='error'>Image is not available.</div>";
                                }
                                else
                                {
                                    //Image Available
                                    ?>
                                    <img src="<?php echo SITEURL; ?>images/medician/<?php echo $image_name; ?>" alt="polio" class="img-responsive img-curve">
                                    <?php
                                }
                            ?>
                           
                         </div>

                         <div class="food-menu-desc">
                           <h4><?php echo $title; ?></h4>
                           <p class="food-price"><?php echo $price; ?></p>
                           <p class="food-detail">
                            <?php echo $description; ?>
                           </p>
                           <br>

                        <a href="#" class="btn btn-primary">Order Now</a>
                         </div>
                        </div>

                        <?php
                      break;
                    }
                }
                else
                {
                    //Medician Not Available
                    echo "<div class='error'>Medician Not Found.</div>";
                }
            ?>

            
            <div class="clearfix"></div>

            

        </div>

    </section>
    <!-- fOOD Menu Section Ends Here -->

<?php include("partials-front/footer.php"); ?>
