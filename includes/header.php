<?php
include('config/constant.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Website</title>
    
    <link rel="stylesheet" href="css/sanindu.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800;900&display=swap');
        *{

            font-family: 'Playfair Display', serif;
        }
        .navbar-new {
    background-color: green;
    display: flex;
    align-items: center;
    justify-content: space-around;
    padding: 1rem;
    flex-direction: row-reverse;

}
    </style>
</head>

<body>
    <!-- Navbar Section Starts Here -->
    <section class="navbar">
        <div class="navbar-new">
        <div class="logo-1">
                <h1  style="border:none;display: flex; align-items:center"> <img height="100px;width:100px" src="images/tckih9hn42jvamc89ffhoq4rta.png" alt="">The Outer Clove </h1>
            </div>

            <div class="menu ">
                <ul class="links">
                    <li>
                        <a href="<?php echo URL; ?>">Home</a>
                    </li>
                    <li>
                        <a href="<?php echo URL; ?>category.php">Categories</a>
                    </li>
                    <li>
                        <a href="<?php echo URL; ?>foods.php">Foods</a>
                    </li>
                    <li>
                        <a href="<?php echo URL; ?>reservation.php">Reservation</a>
                    </li>
                    <li>
                        <a href="#">Contact</a>
                    </li>
                    <?php
                    
                    if (isset($_SESSION['user_id'])) {
                       
                        ?>
                        <li>
                            <a href="<?php echo URL; ?>logout.php">Logout</a>
                        </li>
                        <?php
                    } else {
                        
                        ?>
                        <li>
                            <a href="login.php">Login</a>
                        </li>
                        <?php
                    }
                    ?>
                    
                </ul>
            </div>

            <!-- <div class="clearfix"></div> -->
        </div>
    </section>