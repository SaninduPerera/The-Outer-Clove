<?php
include('includes/header.php');
?>
<style>
     @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800;900&display=swap');
        *{

            font-family: 'Playfair Display', serif;
            margin: 0;
        }
     .food-search {
        background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url(images/photo-1600891964599-f61ba0e24092.avif);
        background-position: center;
        background-size: cover;
        background-repeat: no-repeat;
        
    }
.food-menu-box {
    width: 300px;
    margin: 1%;
    background-color: green;
    padding: 2%;
    float: left;
    border: 2px solid orange;
    border-radius: 15px;
}

.food-menu-img {
    width: 20%;
}
</style>
    <section class="food-search text-center">
        <div class="container">
            
            <form action="<?php echo URL?>search.php" method="POST">
                <input type="search" name="search" placeholder="Search for Food.." required>
                <input type="submit" name="submit" value="Search" class="btn btn-primary">
            </form>

        </div>
    </section>
    <!-- fOOD sEARCH Section Ends Here -->



    <!-- fOOD MEnu Section Starts Here -->
    <section class="food-menu">
    <h2 style="color: red; " class="text-center">All the Signature Dishes</h2>

        <div class="container">


            <?php
        // Display from DB
        $sql2 = "SELECT * FROM food_table";
        $res2 = mysqli_query($conn, $sql2);

        $count2 = mysqli_num_rows($res2);

        if($count2>0){
            while ($row = mysqli_fetch_assoc($res2)) {
                $id = $row['id'];
                $title = $row['title'];
                $description = $row['description'];
                $price = $row['price'];
                $image_name = $row['image_name'];

                ?>
                 <div class="food-menu-box">
                <div class="food-menu-img">

                <?php 
                 if ($image_name == "") {
                    echo "<div class='msg'> not available </div>";
                } else {
                    ?>
                    <img src="<?php echo URL; ?>images/food/<?php echo $image_name; ?>"
                         alt="Pizza" class="img-responsive img-curve">
                    <?php
                }
                ?>
               
                </div>

                  <div class="food-menu-desc">
                    <h4><?php echo $title; ?></h4>
                    <p class="food-price">$<?php echo $price; ?></p>
                    <p class="food-detail"><?php echo $description; ?></p>
                    <br>

                    <a href="<?php echo URL; ?>order.php?id=<?php echo $id; ?>" class="btn btn-primary">Order Now</a>

                    
                </div>
         
            
            </div>

            <?php
                
            }
        }
            else{
                echo "<div class='msg'> not available </div>";
            }
    ?>
            <div class="clearfix"></div>

            

        </div>

    </section>
    
    <?php
include('includes/footer.php');
?>