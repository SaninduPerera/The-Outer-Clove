<?php
include('../config/constant.php');
?>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800;900&display=swap');

  * {

    font-family: 'Playfair Display', serif;
    margin: 0;
  }

  body {

    background-color: whitesmoke;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .dash {

    background-color: green;
    text-align: center;
    padding: 1rem;
    height: 100vh;
    width: 100%;

  }

  .admin {

    display: flex;
    flex-direction: column;

  }

  .dash a {

    text-decoration: none;
    font-size: 2rem;
    margin: 1rem;
    color: red;
    font-weight: 600;
    background-color: yellow;
    padding: 1rem;
    border-radius: 30px;
  }

  h1 {

    color: yellow;
    font-size: 4rem;
    padding: 1rem;
    margin-bottom: 2rem;
  }
</style>
<div class="dash">
  <h1>Administrator Panel</h1>

  <div class="admin">
    <a href="index.php"> home</a>
    <a href="manage-category.php"> category</a>
    <a href="manage-food.php"> food</a>

    <a href="manage-order.php"> orders</a>
    <a href="manage-admin.php"> admin</a>

    <a href="logout.php"> logout</a>
  </div>
</div>
<?php
if (isset($_SESSION['login'])) {
  echo $_SESSION['login'];
  unset($_SESSION['login']);
}
?>