<?php
// if (session_status() === PHP_SESSION_NONE) {
//     session_start();
// }

include('./config/constant.php');

// Check for login error message
if (isset($_SESSION['login_error'])) {
    echo $_SESSION['login_error'];
    unset($_SESSION['login_error']);
}

// Process login form
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check if the user exists
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $row = mysqli_fetch_assoc($result);

        // Verify the password
        if (password_verify($password, $row['password'])) {
            // Password is correct, set session and redirect to dashboard or home page
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['username'] = $row['username'];
            header('location: index.php'); // Change to your dashboard or home page
            exit();
        } else {
            $_SESSION['login_error'] = '<div class="error">Invalid email or password. Please try again.</div>';
            header('location: login.php');
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login</title>
    <!-- Add your styles and CSS links here -->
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

        body {

            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: green;

            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;


        }

        .login {
            margin-bottom: 1rem;

        }

        .container {

            background-color: orange;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;

            width: 300px;

        }

        form {
            display: flex;
            flex-direction: column;
            width: 300px;
            height: 300px;
            justify-content: center;
            gap: 0.4rem;
            padding: 1rem;
        }

        input {
            padding: 0.5rem;
        }

        button {
            padding: 0.5rem;
            background-color: green;
            color: whitesmoke;
            font-size: 1rem;
            border: none;
        }
    </style>
</head>

<body>

    <section class="login">
        <h2 style="color: wheat;">Customer Login</h2>

        <div class="container">

            <form action="" method="post">
                <label for="email">Email:</label>
                <input type="email" name="email" required>

                <label for="password">Password:</label>
                <input type="password" name="password" required>

                <button type="submit" name="login">Login</button>
                <p>Don't have an account? <a href="registration.php">Register here</a></p>

            </form>

        </div>
    </section>

</body>

</html>