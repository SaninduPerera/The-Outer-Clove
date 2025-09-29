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
</style>
<section class="food-search ">
    <div class="container">
        <form action="<?php echo URL; ?>search.php" method="POST">
            <input id="search" type="search" name="search" placeholder="Search for Food.." required>
            <input id="search-btn" type="submit" name="submit" value="Search" class="btn btn-primary">
        </form>
    </div>
</section>
    <section class="categories">
    <h2 class="text-center">Explore Foods</h2>

        <div class="container">

      <?php 
       $sql = "SELECT * FROM category_table";
       $res = mysqli_query($conn, $sql);

       $count = mysqli_num_rows($res);

       if($count>0){
        
            while ($row = mysqli_fetch_assoc($res)) {
                $id = $row['id'];
                $title = $row['title'];
                $image_name = $row['image_name'];

                ?>
               
                <a href="<?php echo URL; ?>food.php?id=<?php echo $id; ?>">

                <div class="box-3 float-container">
                <?php 
                if ($image_name == "") {
                    echo "<div class='msg'> not available </div>";
                } else {
                    ?>
                    <img src="<?php echo URL; ?>images/category/<?php echo $image_name; ?>"
                         alt="Pizza" class="img-responsive img-curve">
                    <?php
                }

                ?>
        

                <h3 class="float-text text-white"><?php echo $title; ?></h3>
                 </div>
                </a>
                <?php
       }
    }
       else{

       }
      ?>

    
            <div class="clearfix"></div>
        </div>
    </section>
    <!-- Categories Section Ends Here -->


    <?php
include('includes/footer.php');
?>