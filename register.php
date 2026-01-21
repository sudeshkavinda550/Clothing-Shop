<?php
@include 'config.php';

// Initialize message array
$message = [];

if(isset($_POST['submit'])){
    // Fix 1: Replace deprecated FILTER_SANITIZE_STRING with htmlspecialchars()
    $name = mysqli_real_escape_string($conn, htmlspecialchars(trim($_POST['name'])));
    
    // Fix 2: Use FILTER_SANITIZE_EMAIL for email (not deprecated)
    $email = mysqli_real_escape_string($conn, filter_var($_POST['email'], FILTER_SANITIZE_EMAIL));
    
    // Fix 3: Replace FILTER_SANITIZE_STRING with htmlspecialchars()
    $pass = htmlspecialchars(trim($_POST['pass']));
    $cpass = htmlspecialchars(trim($_POST['cpass']));
    
    // Fix 4: Get user_type and sanitize
    $user_type = mysqli_real_escape_string($conn, htmlspecialchars(trim($_POST['user_type'])));
    
    // Check if user exists
    $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email'") or die('query failed');
    
    if(mysqli_num_rows($select_users) > 0){
        $message[] = 'User already exists!';
    } else {
        if($pass != $cpass){
            $message[] = 'Confirm password not matched!';
        } else {
            // Fix 5: Use password_hash instead of md5 for better security
            $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
            
            mysqli_query($conn, "INSERT INTO `users`(name, email, password, user_type) VALUES('$name', '$email', '$hashed_password', '$user_type')") or die('query failed');
            
            // Only set success message and redirect if we get here
            $_SESSION['success_message'] = 'Registered successfully!';
            
            // Fix 6: Use exit after header to prevent further execution
            header('location:login.php');
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php 
// Display messages if any
if(isset($message)){
    foreach($message as $msg){
        echo '
        <div class="message">
            <span>'.$msg.'</span>
            <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
        </div>
        ';
    }
}

// Display success message from session if exists
if(isset($_SESSION['success_message'])){
    echo '
    <div class="message">
        <span>'.$_SESSION['success_message'].'</span>
        <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
    </div>
    ';
    unset($_SESSION['success_message']);
}
?>

<section class="form-container">
    <form action="" method="post">
        <h3>Register Now</h3>
        <input type="text" name="name" class="box" placeholder="Enter your username" required>
        <input type="email" name="email" class="box" placeholder="Enter your email" required>
        <input type="password" name="pass" class="box" placeholder="Enter your password" required>
        <input type="password" name="cpass" class="box" placeholder="Confirm your password" required>
        
        <select name="user_type" class="box" required>
            <option value="" disabled selected>Select user type</option>
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>
        
        <input type="submit" class="btn" name="submit" value="Register Now">
        <p>Already have an account? <a href="login.php">Login now</a></p>
    </form>
</section>

</body>
</html>