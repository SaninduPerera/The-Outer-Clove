<?php
include('includes/header.php');
?>
<style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800;900&display=swap');
       
       @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@200;400;500;600;700;800;900&display=swap');

       * {
           margin: 0 0;
           padding: 0 0;
           font-family: 'Playfair Display', serif;

           text-decoration: none;
           list-style: none;
       }
     .food-search {
        background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url(images/photo-1600891964599-f61ba0e24092.avif);
        background-position: center;
        background-size: cover;
        background-repeat: no-repeat;
        
    }
</style>
   

    <section class="food-search text-center">
        <div class="container">

        <?php 
        $search = $_POST['search']; 
         ?>
            <h2> Foods on <a href="" class="text-white">"<?php echo $search; ?>"</a></h2>
            <!-- <form action="food-search.html" method="POST">
                <input type="search" name="search" placeholder="Search for Food.." required>
                <input type="submit" name="submit" value="Search" class="btn btn-primary">
            </form> -->

        </div>
    </section>
    <!-- fOOD sEARCH Section Ends Here -->



    <!-- fOOD MEnu Section Starts Here -->
    <section class="food-menu">
    <h2 class="text-center">Food Menu</h2>

        <div class="container">

      

            <?php 
            
            $sql = "SELECT * FROM FOOD_TABLE WHERE title LIKE '%$search%' OR description LIKE '%$search%'";
            $res = mysqli_query($conn, $sql);
            $count = mysqli_num_rows($res);

            if($count > 0) {
                while($row = mysqli_fetch_assoc($res)) {
                    $id = $row['id'];
                    $title = $row['title'];
                    $price = $row['price'];
                    $description = $row['description'];
                    $image_name = $row['image_name'];
                    ?>
                    <div class="food-menu-box">
                        <div class="food-menu-img">
                            <?php 
                            if($image_name == ""){
                                echo "<div class='msg'>Not available</div>";
                            } else {
                            ?>
                            <img src="<?php echo URL; ?>images/food/<?php echo $image_name; ?>" id="item" style="width: 100px; height: 100px;">
                            <?php 
                            }
                            ?>
                        </div>
                        <div class="food-menu-desc">
                            <h4><?php echo $title; ?></h4>
                            <p class="food-price">$<?php echo $price; ?></p>
                            <p class="food-detail"><?php echo $description; ?></p>
                            <br>
                            <a href="#" class="btn btn-primary">Order Now</a>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<div class='msg'>Not found</div>";
            }
            ?>


            <div class="clearfix"></div>

            

        </div>

    </section>
    
    <?php
include('includes/footer.php');
?>