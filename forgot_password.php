<?php
session_start(); // Moved to top
@include 'config.php';

// Initialize message array
$message = [];

if(isset($_POST['submit'])){
    // Modern approach for sanitizing input - no FILTER_SANITIZE_STRING
    $email = mysqli_real_escape_string($conn, filter_var($_POST['email'], FILTER_SANITIZE_EMAIL));
    $current_pass = htmlspecialchars(trim($_POST['current_pass']), ENT_QUOTES, 'UTF-8');
    $new_pass = htmlspecialchars(trim($_POST['new_pass']), ENT_QUOTES, 'UTF-8');
    $confirm_pass = htmlspecialchars(trim($_POST['confirm_pass']), ENT_QUOTES, 'UTF-8');
    
    // Check if the passwords match first (before database queries)
    if($new_pass != $confirm_pass){
        $message[] = 'New password and confirm password do not match!';
    } else {
        // Check if email exists
        $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email'") or die('query failed');
        
        if(mysqli_num_rows($select_users) > 0){
            $row = mysqli_fetch_assoc($select_users);
            
            // OPTION 1: If you've already updated to password_hash in register.php
            if(password_verify($current_pass, $row['password'])) {
                // Hash the new password with modern method
                $hashed_new_pass = password_hash($new_pass, PASSWORD_DEFAULT);
                
                // Update password in the database
                mysqli_query($conn, "UPDATE `users` SET password = '$hashed_new_pass' WHERE email = '$email'") or die('query failed');
                $message[] = 'Password updated successfully!';
            } else {
                $message[] = 'Incorrect current password!';
            }
            
            /* OPTION 2: If you're still using MD5 in your system (comment out Option 1 and uncomment this if needed)
            $md5_current_pass = md5($current_pass);
            if($md5_current_pass === $row['password']) {
                // Update password in the database (still using md5 for consistency)
                $md5_new_pass = md5($new_pass);
                mysqli_query($conn, "UPDATE `users` SET password = '$md5_new_pass' WHERE email = '$email'") or die('query failed');
                $message[] = 'Password updated successfully!';
            } else {
                $message[] = 'Incorrect current password!';
            }
            */
        } else {
            $message[] = 'Email not found!';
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
    <title>Reset Password</title>
    
    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- custom css file link  -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php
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
?>
    
<section class="form-container">
    <form action="" method="post">
        <h3>Reset Password</h3>
        <input type="email" name="email" class="box" placeholder="Enter your email" required>
        <input type="password" name="current_pass" class="box" placeholder="Enter your current password" required>
        <input type="password" name="new_pass" class="box" placeholder="Enter your new password" required>
        <input type="password" name="confirm_pass" class="box" placeholder="Confirm your new password" required>
        <input type="submit" class="btn" name="submit" value="Reset Password">
        <p><a href="login.php">Back to login</a></p>
    </form>
</section>

</body>
</html>