<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
   exit;
}

if(isset($_POST['add_to_wishlist'])){

    $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $product_price = mysqli_real_escape_string($conn, $_POST['product_price']);
    $product_image = mysqli_real_escape_string($conn, $_POST['product_image']);
    
    $check_wishlist_numbers = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

    $check_cart_numbers = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

    if(mysqli_num_rows($check_wishlist_numbers) > 0){
        $message[] = 'already added to wishlist';
    } elseif(mysqli_num_rows($check_cart_numbers) > 0){
        $message[] = 'already added to cart';
    } else{
        mysqli_query($conn, "INSERT INTO `wishlist`(user_id, pid, name, price, image) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_image')") or die('query failed');
        $message[] = 'product added to wishlist';
    }

}

if(isset($_POST['add_to_cart'])){

    $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $product_price = mysqli_real_escape_string($conn, $_POST['product_price']);
    $product_image = mysqli_real_escape_string($conn, $_POST['product_image']);
    $product_quantity = mysqli_real_escape_string($conn, $_POST['product_quantity']);
    $product_size = mysqli_real_escape_string($conn, $_POST['product_size']);
    $product_color = mysqli_real_escape_string($conn, $_POST['product_color']);

    $check_cart_numbers = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id' AND size = '$product_size' AND color = '$product_color'") or die('query failed');

    if(mysqli_num_rows($check_cart_numbers) > 0){
        $message[] = 'already added to cart with the selected size and color';
    } else{

        $check_wishlist_numbers = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

        if(mysqli_num_rows($check_wishlist_numbers) > 0){
            mysqli_query($conn, "DELETE FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');
        }

        mysqli_query($conn, "INSERT INTO `cart`(user_id, pid, name, price, quantity, image, size, color) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_quantity', '$product_image', '$product_size', '$product_color')") or die('query failed');
        $message[] = 'product added to cart';
    }

}

?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>quick view</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/style.css">

  

</head>
<body>
   
<?php @include 'header.php'; ?>

<section class="quick-view">

    <h1 class="title">product details</h1>

    <?php  
        if(isset($_GET['pid'])){
            $pid = $_GET['pid'];
            $select_products = mysqli_query($conn, "SELECT * FROM `products` WHERE id = '$pid'") or die('query failed');
            if(mysqli_num_rows($select_products) > 0){
                while($fetch_products = mysqli_fetch_assoc($select_products)){
    ?>
    <form action="" method="POST">
         <!-- Image Carousel -->
         <div class="carousel" id="carousel-<?php echo $fetch_products['id']; ?>">
           <div class="carousel-container">
             <?php if(!empty($fetch_products['image'])): ?>
             <div class="carousel-slide">
               <img src="uploaded_img/<?php echo $fetch_products['image']; ?>" alt="">
             </div>
             <?php endif; ?>
             
             <?php for($i = 2; $i <= 5; $i++): 
               $imgField = "image$i";
               if(isset($fetch_products[$imgField]) && !empty($fetch_products[$imgField])):
             ?>
             <div class="carousel-slide">
               <img src="uploaded_img/<?php echo $fetch_products[$imgField]; ?>" alt="">
             </div>
             <?php 
               endif;
             endfor; ?>
           </div>
           
           <?php
           // Count how many images this product has
           $imageCount = !empty($fetch_products['image']) ? 1 : 0; // Start with 1 for the main image if exists
           for($i = 2; $i <= 5; $i++) {
             $imgField = "image$i";
             if(isset($fetch_products[$imgField]) && !empty($fetch_products[$imgField])) {
               $imageCount++;
             }
           }
           
           // Only show carousel controls if there's more than one image
           if($imageCount > 1):
           ?>
           <div class="carousel-arrow prev" onclick="moveSlide(<?php echo $fetch_products['id']; ?>, -1); event.stopPropagation();">
             <i class="fas fa-chevron-left"></i>
           </div>
           <div class="carousel-arrow next" onclick="moveSlide(<?php echo $fetch_products['id']; ?>, 1); event.stopPropagation();">
             <i class="fas fa-chevron-right"></i>
           </div>
           
           <div class="carousel-dots">
             <?php for($i = 0; $i < $imageCount; $i++): ?>
             <div class="carousel-dot <?php echo $i === 0 ? 'active' : ''; ?>" 
                  onclick="goToSlide(<?php echo $fetch_products['id']; ?>, <?php echo $i; ?>); event.stopPropagation();"></div>
             <?php endfor; ?>
           </div>
           <?php endif; ?>
         </div>
         
         <div class="name"><?php echo $fetch_products['name']; ?></div>
         <div class="price">Rs-<?php echo $fetch_products['price']; ?>/-</div>
         <div class="details"><?php echo $fetch_products['details']; ?></div>

         <!-- Size Dropdown -->
         <label for="product_size">Size:</label>
         <select name="product_size" required>
            <option value="" disabled selected>Select size</option>
            <?php 
               $sizes = explode(',', $fetch_products['size']); 
               foreach($sizes as $size){
                  echo "<option value='".trim($size)."'>".trim($size)."</option>";
               }
            ?>
         </select>

         <!-- Color Dropdown -->
         <label for="product_color">Color:</label>
         <select name="product_color" required>
            <option value="" disabled selected>Select color</option>
            <?php 
               $colors = explode(',', $fetch_products['color']); 
               foreach($colors as $color){
                  echo "<option value='".trim($color)."'>".trim($color)."</option>";
               }
            ?>
         </select>

         <input type="number" name="product_quantity" value="1" min="0" class="qty">
         <input type="hidden" name="product_id" value="<?php echo $fetch_products['id']; ?>">
         <input type="hidden" name="product_name" value="<?php echo $fetch_products['name']; ?>">
         <input type="hidden" name="product_price" value="<?php echo $fetch_products['price']; ?>">
         <input type="hidden" name="product_image" value="<?php echo $fetch_products['image']; ?>">
         <input type="submit" value="add to wishlist" name="add_to_wishlist" class="option-btn">
         <input type="submit" value="add to cart" name="add_to_cart" class="btn">
      </form>
    <?php
                }
            }else{
                echo '<p class="empty">no products details available!</p>';
            }
        }
    ?>

    <div class="more-btn">
        <a href="home.php" class="option-btn">go to home page</a>
    </div>

</section>

<?php @include 'footer.php'; ?>

<script>
// Store current slide index for each carousel
const carouselStates = {};

function initCarousel(productId) {
  // Initialize state if not already done
  if (!carouselStates[productId]) {
    carouselStates[productId] = {
      currentSlide: 0,
      totalSlides: document.querySelectorAll(`#carousel-${productId} .carousel-slide`).length
    };
  }
  return carouselStates[productId];
}

function updateCarousel(productId) {
  const state = carouselStates[productId];
  const container = document.querySelector(`#carousel-${productId} .carousel-container`);
  const dots = document.querySelectorAll(`#carousel-${productId} .carousel-dot`);
  
  // Update slides position
  container.style.transform = `translateX(-${state.currentSlide * 100}%)`;
  
  // Update dots
  dots.forEach((dot, index) => {
    if (index === state.currentSlide) {
      dot.classList.add('active');
    } else {
      dot.classList.remove('active');
    }
  });
}

function moveSlide(productId, direction) {
  const state = initCarousel(productId);
  state.currentSlide += direction;
  
  // Handle wrapping
  if (state.currentSlide < 0) {
    state.currentSlide = state.totalSlides - 1;
  } else if (state.currentSlide >= state.totalSlides) {
    state.currentSlide = 0;
  }
  
  updateCarousel(productId);
  // Prevent default form submission or link clicking
  event.preventDefault();
  // Prevent event from bubbling up
  event.stopPropagation();
}

function goToSlide(productId, slideIndex) {
  const state = initCarousel(productId);
  state.currentSlide = slideIndex;
  updateCarousel(productId);
  // Prevent default form submission or link clicking
  event.preventDefault();
  // Prevent event from bubbling up
  event.stopPropagation();
}

// Initialize carousels when page loads
document.addEventListener('DOMContentLoaded', function() {
  const carousels = document.querySelectorAll('.carousel');
  carousels.forEach(carousel => {
    const productId = carousel.id.split('-')[1];
    initCarousel(productId);
  });
  
  // Prevent carousel click from triggering form submission
  document.querySelectorAll('.carousel').forEach(carousel => {
    carousel.addEventListener('click', function(event) {
      event.stopPropagation();
    });
  });
});
</script>

<script src="js/script.js"></script>

</body>
</html>