<?php
include('includes/header.php');

if (isset($_POST['submit'])) {
    $customer = $_POST['full-name'];
    $phone_no = $_POST['contact'];
    $person = $_POST['person'];
    $date = $_POST['reservation-date'];
    $time = $_POST['reservation-time'];
    $message = $_POST['message'];

    $sql2 = "INSERT INTO reservation_table 
             SET customer_name = '$customer',
                 phone_number = '$phone_no',
                 person = '$person',
                 reservation_date = '$date',
                 reservation_time = '$time',
                 message = '$message'";

    $res2 = mysqli_query($conn, $sql2); // Execute the query
    
    if ($res2 == true) {
        $_SESSION['reservation'] = '<div class="success">Order Added</div>';
        header('location:' . URL);
        
    } else {
        $_SESSION['reservation'] = '<div class="error">Failed</div>';
        header('location:' . URL);
    }
}
?>

<style>

    .order{

        background-color: green;
    }
</style>

<section class="reservation">
    <div class="container">
        <!-- <h2 class="text-center text-white">Fill this form to make a reservation.</h2> -->

        <form action="" method="post" class="order">
            <fieldset>
                <legend>Reservation Information</legend>

                <div class="order-label">Full Name</div>
                <input type="text" name="full-name" placeholder="" class="input-responsive" required>

                <div class="order-label">Phone Number</div>
                <input type="tel" name="contact" placeholder="" class="input-responsive" required>

                <div class="order-label">Number of Persons</div>
                <input type="number" name="person" class="input-responsive" value="1" required>

                <div class="order-label">Date</div>
                <input type="date" name="reservation-date" class="input-responsive" required>

                <div class="order-label">Time</div>
                <input type="time" name="reservation-time" class="input-responsive" required>

                <div class="order-label">Additional Message</div>
                <textarea name="message" rows="5" placeholder="" class="input-responsive"></textarea>

                <input type="submit" name="submit" value="Confirm Reservation" class="btn btn-primary">
            </fieldset>
        </form>
    </div>
</section>

<?php
include('includes/footer.php');
?>
