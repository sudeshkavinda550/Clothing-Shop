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
   <title>men</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php @include 'header.php'; ?>

<section class="heading">
    <h3>Welcome to mens section</h3>
    
</section>

<section class="about">

    <div class="flex">

        <div class="image">
            <img src="images/men 1.jpg" alt="">
        </div>

        <div class="content">
            <h3>Trending Men's Fashion</h3>
            <p>Stay ahead of the style game with our latest collection curated for the modern man. From streetwear to business casual, our selection includes the trendiest outfits that combine fashion and functionality. Whether you're upgrading your wardrobe or looking for the perfect weekend fit, you'll find versatile pieces that express your personality with confidence.</p>
            <a href="shop.php" class="btn">shop now</a>
        </div>

    </div>

    <div class="flex">

        <div class="content">
            <h3>what we provide?</h3>
            <p>Our men’s collection offers a perfect blend of comfort, durability, and modern style. From casual wear like t-shirts and jeans to formal shirts, trousers, and blazers, we cater to every occasion. We also provide a variety of seasonal essentials such as jackets, sweatshirts, and ethnic wear. Whether you're dressing for work, a party, or a relaxed weekend, our curated men’s section ensures you always look your best.</p>
            <a href="contact.php" class="btn">contact us</a>
        </div>

        <div class="image">
            <img src="images/men 2.jpg" alt="">
        </div>

    </div>

    <div class="flex">

        <div class="image">
            <img src="images/men 3.jpg" alt="">
        </div>

        <div class="content">
            <h3>Everyday Essentials</h3>
            <p>Our men’s collection offers premium everyday essentials designed with comfort and durability in mind. Explore a wide range of classic t-shirts, polos, chinos, joggers, and underwear crafted from quality fabrics. These staples are perfect for daily wear, ensuring you feel great and look sharp from morning to night.

</p>
           
        </div>

    </div>

</section>

<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>