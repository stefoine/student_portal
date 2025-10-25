<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") { // if the request is "post"
    $email = trim($_POST["email"]); // declaring a variable in the index[email]
    $password = trim($_POST["password"]);
    $usersFile = "users.json"; // getting the path
    $users = file_exists($usersFile) ? json_decode(file_get_contents($usersFile), true) : []; // ternary operator
    // if (file_exists($usersFile)) {
    //     json_decode(file_get_contents($usersFile), true)
    // } else {
    //     $users = [];
    // }

foreach ($users as $user) {
    if ($user["email"] === $email && password_verify($password, $user["password"])) {
        $_SESSION["user"] = $user;
        header("Location: dashboard.php");
        exit;
    }
}

$error = "Invalid email or password";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Login to Student Portal</h2>
        <!-- SUCCESS -->
        <?php if (isset($_GET["registered"])) echo "<p style='color:green;'> Registration Successful! Please Login.</p>"; ?>
        <!-- ERROR -->
        <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <form action="" method="POST">
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button class="btn" type="submit">Login</button>
        </form>

        <p>Dont have an account? <a href="register.php">Register</a></p>
    </div>
</body>
</html>