<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>women</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php @include 'header.php'; ?>

<section class="heading">
    <h3>Welcome to womens section</h3>
    
</section>

<section class="about">

    <div class="flex">

        <div class="image">
            <img src="images/women 1.jpg" alt="">
        </div>

        <div class="content">
            <h3>why choose us?</h3>
            <p>We offer trendy, affordable fashion crafted with premium-quality fabrics to ensure long-lasting wear. Enjoy fast shipping, hassle-free returns, and 24/7 customer support, all designed to give you a smooth and satisfying shopping experience.</p>
            <a href="shop.php" class="btn">shop now</a>
        </div>

    </div>

    <div class="flex">

        <div class="content">
            <h3>what we provide?</h3>
            <p>Our women’s collection offers a diverse range of fashion-forward clothing, including elegant dresses, trendy tops, comfortable loungewear, office wear, ethnic outfits, and seasonal essentials. We focus on combining style, quality, and affordability to help every woman express her unique personality with confidence and comfort.</p>
            <a href="contact.php" class="btn">contact us</a>
        </div>

        <div class="image">
            <img src="images/women 2.jpg" alt="">
        </div>

    </div>

    <div class="flex">

        <div class="image">
            <img src="images/women 3.jpg" alt="">
        </div>

        <div class="content">
            <h3>who we are?</h3>
            <p>We are a passionate team of fashion enthusiasts dedicated to bringing you the latest trends in clothing for men, women, and kids. Our mission is to make high-quality, stylish, and affordable apparel accessible to everyone. With a focus on comfort, design, and customer satisfaction, we aim to be your go-to destination for all your fashion needs.

</p>
           
        </div>

    </div>

</section>


<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>