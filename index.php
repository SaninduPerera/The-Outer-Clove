<?php
include('includes/header.php');
?>
<style> 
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
<section class="food-search ">
    <div class="container">
        <form action="<?php echo URL; ?>search.php" method="POST">
            <input id="search" type="search" name="search" placeholder="Search for Food.." required>
            <input id="search-btn" type="submit" name="submit" value="Search" class="btn btn-primary">
        </form>
    </div>
</section>
<!-- < -->



<style>


    .food-search{
        background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url(images/photo-1600891964599-f61ba0e24092.avif);

        background-position: center;
        background-size: cover;
        background-repeat: no-repeat;

    }
    .food-menu-desc{
        color: wheat;
    }
</style>


<?php 
if (isset($_SESSION['order'])) {
    echo $_SESSION['order'];
    unset($_SESSION['order']);

    if (isset($_SESSION['reservation'])) {
        echo $_SESSION['reservation'];
        unset($_SESSION['reservation']);
    }
}
?>




<section class="food-menu">
<h2 style="color: red; " class="text-center">All the Signature Dishes</h2>


        <div class="container-1">

            <?php
        // Display from DB
        $sql2 = "SELECT * FROM food_table";
        $res2 = mysqli_query($conn, $sql2);

        $count2 = mysqli_num_rows($res2);

        if($count2>0){
            while ($row = mysqli_fetch_assoc($res2)) {
                $id = $row['id'];
                $title = $row['title'];
                $price = $row['price'];
                $description = $row['description'];
                $image_name = $row['image_name'];

                ?>
                   <div style="width: 400px;" class="food-menu-box">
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
                    <p style="color: wheat;" class="food-detail"><?php echo $description; ?></p>
                    <br>

                    <a style="border-radius: 0;" href="<?php echo URL; ?>order.php?id=<?php echo $id; ?>" class="btn btn-primary">purchase</a>

                </div>
            </div>
                <?php
                
        }
    }
        else{
            echo "<div class='msg'> not available </div>";
        }
?>
        


            <!-- <div class="clearfix"></div> -->

            

        </div>

        <p class="text-center">
            <a href="#">See All Foods</a>
        </p>
    </section>


<!-- Add this section to your index.php file -->


<?php
include('includes/footer.php');
?>
