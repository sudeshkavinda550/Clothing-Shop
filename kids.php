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
   <title>kids</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php @include 'header.php'; ?>

<section class="heading">
    <h3>Welcome to kids section</h3>
    
</section>

<section class="about">

    <div class="flex">

        <div class="image">
            <img src="images/kids 2.jpg" alt="">
        </div>

        <div class="content">
            <h3>Fun & Playful Designs</h3>
            <p>Our kidswear is full of vibrant colors, adorable prints, and characters they love! Whether it’s cartoon-themed t-shirts or animal-printed pajamas, every piece brings excitement and creativity to your child’s wardrobe. Let your kids explore their imagination through outfits made just for them.</p>
            <a href="shop.php" class="btn">shop now</a>
        </div>

    </div>

    <div class="flex">

        <div class="content">
            <h3>what we provide?</h3>
            <p>We offer a joyful and colorful range of kidswear designed for comfort, fun, and adventure. From everyday essentials to party outfits, our kids collection includes soft cotton t-shirts, cozy hoodies, playful dresses, shorts, jeans, and seasonal wear. All clothing is made with breathable, skin-friendly fabrics to keep your little ones comfortable all day long.</p>
            <a href="contact.php" class="btn">contact us</a>
        </div>

        <div class="image">
            <img src="images/kids 1.jpg" alt="">
        </div>

    </div>

    <div class="flex">

        <div class="image">
            <img src="images/kids 3.jpg" alt="">
        </div>

        <div class="content">
            <h3>Safe & Comfortable Materials</h3>
            <p>We prioritize your child’s safety and comfort. That’s why all our kids' clothes are made from high-quality, non-irritating fabrics that are gentle on the skin. Easy to wear, machine washable, and designed to move with your child—our collection ensures your child feels as good as they look.

</p>
           
        </div>

    </div>

</section>
<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>