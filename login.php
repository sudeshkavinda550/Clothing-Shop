<?php
session_start(); // Moved to the top to avoid potential header issues
@include 'config.php';

// Initialize message array
$message = [];

if(isset($_POST['submit'])){
   // Replace FILTER_SANITIZE_STRING with htmlspecialchars() for proper sanitization
   $email = mysqli_real_escape_string($conn, filter_var($_POST['email'], FILTER_SANITIZE_EMAIL));
   $pass = htmlspecialchars(trim($_POST['pass']));

   // First check if the email exists
   $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email'") or die('query failed');

   if(mysqli_num_rows($select_users) > 0){
      $row = mysqli_fetch_assoc($select_users);
      
      // IMPORTANT: This assumes you've updated to password_hash in register.php
      // If you're still using md5 in your database, use the commented line instead
      if(password_verify($pass, $row['password'])) {
      // If you haven't updated register.php yet, use this line instead:
      // if(md5($pass) === $row['password']){
         
         if($row['user_type'] == 'admin'){
            $_SESSION['admin_name'] = $row['name'];
            $_SESSION['admin_email'] = $row['email'];
            $_SESSION['admin_id'] = $row['id'];
            header('location:admin_page.php');
            exit(); // Add exit to prevent further execution
         } elseif($row['user_type'] == 'user'){
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['user_email'] = $row['email'];
            $_SESSION['user_id'] = $row['id'];
            header('location:index.php');
            exit(); // Add exit to prevent further execution
         } else {
            $message[] = 'no user found!';
         }
      } else {
         $message[] = 'incorrect email or password!';
      }
   } else {
      $message[] = 'incorrect email or password!';
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>

<?php
if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}
?>
   
<section class="form-container">
   <form action="" method="post">
      <h3>Login Now</h3>
      <input type="email" name="email" class="box" placeholder="Enter your email" required>
      <input type="password" name="pass" class="box" placeholder="Enter your password" required>
      <input type="submit" class="btn" name="submit" value="Login Now">
      <p>Don't have an account? <a href="register.php">Register now</a></p>
      <p><a href="forgot_password.php">Forgot password?</a></p>
   </form>
</section>

</body>
</html>