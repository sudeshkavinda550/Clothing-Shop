<?php  
@include 'config.php';  
session_start();  
$admin_id = $_SESSION['admin_id'];  

if(!isset($admin_id)){    
  header('location:login.php'); 
};  

if(isset($_POST['update_product'])){     
  $update_p_id = $_POST['update_p_id'];    
  $name = mysqli_real_escape_string($conn, $_POST['name']);    
  $price = mysqli_real_escape_string($conn, $_POST['price']);    
  $details = mysqli_real_escape_string($conn, $_POST['details']);
  $size = mysqli_real_escape_string($conn, $_POST['size']);
  $color = mysqli_real_escape_string($conn, $_POST['color']);
  $category = mysqli_real_escape_string($conn, $_POST['category']);
       
  // Update basic product details
  mysqli_query($conn, "UPDATE `products` SET name = '$name', details = '$details', price = '$price', 
          size = '$size', color = '$color', category = '$category' WHERE id = '$update_p_id'") or die('query failed');
  
  // Process all images - up to 5
  for($i = 1; $i <= 5; $i++) {
    $imgField = $i === 1 ? "image" : "image$i";
    $oldImgField = $i === 1 ? "update_p_image" : "update_p_image$i";
    
    if(isset($_FILES[$imgField]) && !empty($_FILES[$imgField]['name'])) {
      $image = $_FILES[$imgField]['name'];
      $image_size = $_FILES[$imgField]['size'];
      $image_tmp_name = $_FILES[$imgField]['tmp_name'];
      $image_folder = 'uploaded_img/'.$image;
      $old_image = isset($_POST[$oldImgField]) ? $_POST[$oldImgField] : '';
      
      // Check image size
      if($image_size > 2000000){
        $message[] = "Image $i file size is too large!";
      } else {
        // Update database with new image
        $dbField = $i === 1 ? "image" : "image$i";
        mysqli_query($conn, "UPDATE `products` SET $dbField = '$image' WHERE id = '$update_p_id'") or die('query failed');
        
        // Upload new image file and delete old one if it exists
        move_uploaded_file($image_tmp_name, $image_folder);
        if(!empty($old_image)){
          $old_image_path = 'uploaded_img/'.$old_image;
          if(file_exists($old_image_path) && is_file($old_image_path)){
              unlink($old_image_path);
          }
      }
    }
    }
  }
     
  $message[] = 'Product updated successfully!';  
}  
?>  

<!DOCTYPE html> 
<html lang="en"> 
<head>    
  <meta charset="UTF-8">    
  <meta http-equiv="X-UA-Compatible" content="IE=edge">    
  <meta name="viewport" content="width=device-width, initial-scale=1.0">    
  <title>Update Product</title>     
  <!-- font awesome cdn link  -->    
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">     
  <!-- custom admin css file link  -->    
  <link rel="stylesheet" href="css/admin_style.css">
  
</head> 
<body>     
  <?php @include 'admin_header.php'; ?>  

  <section class="update-product">  
  <?php     
    $update_id = $_GET['update'];    
    $select_products = mysqli_query($conn, "SELECT * FROM `products` WHERE id = '$update_id'") or die('query failed');    
    if(mysqli_num_rows($select_products) > 0){       
      while($fetch_products = mysqli_fetch_assoc($select_products)){ 
  ?>  

  <form action="" method="post" enctype="multipart/form-data">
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
          if(!empty($fetch_products[$imgField])):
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
        if(!empty($fetch_products[$imgField])) {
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
    
    <!-- Hidden fields for form submission -->
    <input type="hidden" value="<?php echo $fetch_products['id']; ?>" name="update_p_id">
    <input type="hidden" value="<?php echo $fetch_products['image']; ?>" name="update_p_image">
    <?php for($i = 2; $i <= 5; $i++): 
      $imgField = "image$i";
      if(!empty($fetch_products[$imgField])):
    ?>
    <input type="hidden" value="<?php echo $fetch_products[$imgField]; ?>" name="update_p_image<?php echo $i; ?>">
    <?php endif; endfor; ?>
    
    <!-- Product information fields -->
    <input type="text" class="box" value="<?php echo $fetch_products['name']; ?>" required placeholder="Update product name" name="name">
    
    <select name="category" class="box" required>
      <option value="Men" <?php if($fetch_products['category'] === 'Men') echo 'selected'; ?>>Men</option>
      <option value="Women" <?php if($fetch_products['category'] === 'Women') echo 'selected'; ?>>Women</option>
      <option value="Kids" <?php if($fetch_products['category'] === 'Kids') echo 'selected'; ?>>Kids</option>
    </select>
    
    <input type="number" min="0" class="box" value="<?php echo $fetch_products['price']; ?>" required placeholder="Update product price" name="price">
    <textarea name="details" class="box" required placeholder="Update product details" cols="30" rows="10"><?php echo $fetch_products['details']; ?></textarea>
    <input type="text" class="box" value="<?php echo $fetch_products['size']; ?>" required placeholder="Update size" name="size">
    <input type="text" class="box" value="<?php echo $fetch_products['color']; ?>" required placeholder="Update color" name="color">
    
    <!-- Image upload sections -->
    <h3>Update Images</h3>
    
    <div class="image-upload-group">
      <div class="image-preview">Image 1 (Main):</div>
      <?php if(!empty($fetch_products['image'])): ?>
        <div>Current: <?php echo $fetch_products['image']; ?></div>
      <?php endif; ?>
      <input type="file" accept="image/jpg, image/jpeg, image/png" class="box" name="image">
    </div>
    
    <?php for($i = 2; $i <= 5; $i++): 
      $imgField = "image$i";
    ?>
    <div class="image-upload-group">
      <div class="image-preview">Image <?php echo $i; ?>:</div>
      <?php if(!empty($fetch_products[$imgField])): ?>
        <div>Current: <?php echo $fetch_products[$imgField]; ?></div>
      <?php endif; ?>
      <input type="file" accept="image/jpg, image/jpeg, image/png" class="box" name="<?php echo $imgField; ?>">
    </div>
    <?php endfor; ?>
    
    <input type="submit" value="Update Product" name="update_product" class="btn">
    <a href="admin_products.php" class="option-btn">Go Back</a> 
  </form>  

  <?php       
      }    
    } else {       
      echo '<p class="empty">No product selected for update</p>';    
    } 
  ?>  
  </section>              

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
    // Prevent event from bubbling up
    event.stopPropagation();
  }

  function goToSlide(productId, slideIndex) {
    const state = initCarousel(productId);
    state.currentSlide = slideIndex;
    updateCarousel(productId);
    // Prevent event from bubbling up
    event.stopPropagation();
  }

  // Initialize all carousels when page loads
  document.addEventListener('DOMContentLoaded', function() {
    const carousels = document.querySelectorAll('.carousel');
    carousels.forEach(carousel => {
      const productId = carousel.id.split('-')[1];
      initCarousel(productId);
    });
  });
  </script>

  <script src="js/admin_script.js"></script>  
</body> 
</html>