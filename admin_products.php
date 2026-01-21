<?php
@include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
header('location:login.php');
}

if(isset($_POST['add_product'])){

$name = mysqli_real_escape_string($conn, $_POST['name']);
$price = mysqli_real_escape_string($conn, $_POST['price']);
$details = mysqli_real_escape_string($conn, $_POST['details']);
$size = mysqli_real_escape_string($conn, $_POST['size']);
$color = mysqli_real_escape_string($conn, $_POST['color']);
$category = mysqli_real_escape_string($conn, $_POST['category']);

// Images
$images = [];
for($i = 1; $i <= 5; $i++) {
$imgName = $_FILES["image$i"]['name'];
$imgTmp = $_FILES["image$i"]['tmp_name'];
$imgSize = $_FILES["image$i"]['size'];
$imgPath = "uploaded_img/" . $imgName;

if(!empty($imgName)){
if($imgSize > 2000000){
$message[] = "Image $i size is too large!";
} else {
move_uploaded_file($imgTmp, $imgPath);
}
}
$images[] = $imgName;
}

$select_product_name = mysqli_query($conn, "SELECT name FROM `products` WHERE name = '$name'") or die('query failed');

if(mysqli_num_rows($select_product_name) > 0){
$message[] = 'Product name already exists!';
} else {
$insert = mysqli_query($conn, "INSERT INTO `products`(name, category, details, price, size, color, image, image2, image3, image4, image5)
VALUES('$name', '$category', '$details', '$price', '$size', '$color',
'{$images[0]}', '{$images[1]}', '{$images[2]}', '{$images[3]}', '{$images[4]}')")
or die('query failed');

if($insert){
$message[] = 'Product added successfully!';
}
}
}

if(isset($_GET['delete'])){
  $delete_id = (int)$_GET['delete'];
  $select_images = mysqli_query($conn, "SELECT image, image2, image3, image4, image5 FROM `products` WHERE id = $delete_id") or die(mysqli_error($conn));
  $fetch_images = mysqli_fetch_assoc($select_images);
  foreach($fetch_images as $img){
      if($img) @unlink('uploaded_img/'.$img);
  }
  mysqli_query($conn, "DELETE FROM `products` WHERE id = $delete_id") or die(mysqli_error($conn));
  mysqli_query($conn, "DELETE FROM `wishlist` WHERE pid = $delete_id") or die(mysqli_error($conn));
  mysqli_query($conn, "DELETE FROM `cart` WHERE pid = $delete_id") or die(mysqli_error($conn));
  header('location:admin_products.php');
  exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Clothing Products</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="css/admin_style.css">

</head>
<body>

<?php @include 'admin_header.php'; ?>

<section class="add-products">
<form action="" method="POST" enctype="multipart/form-data">
<h3>Add New Clothing Product</h3>
<input type="text" class="box" required placeholder="Enter product name" name="name">
<select name="category" class="box" required>
<option value="" disabled selected>Select Category</option>
<option value="Men">Men</option>
<option value="Women">Women</option>
<option value="Kids">Kids</option>
</select>


<input type="number" min="0" class="box" required placeholder="Enter product price" name="price">
<textarea name="details" class="box" required placeholder="Enter product details" cols="30" rows="5"></textarea>
<input type="text" class="box" required placeholder="Enter Size" name="size">
<input type="text" class="box" required placeholder="Enter color" name="color">
<label>Upload up to 5 Images</label><br>
<input type="file" accept="image/*" name="image1" class="box" required><br>
<input type="file" accept="image/*" name="image2" class="box"><br>
<input type="file" accept="image/*" name="image3" class="box"><br>
<input type="file" accept="image/*" name="image4" class="box"><br>
<input type="file" accept="image/*" name="image5" class="box"><br>
<input type="submit" value="Add Product" name="add_product" class="btn">
</form>
</section>


<section class="show-products">
<div class="box-container">
<?php
$select_products = mysqli_query($conn, "SELECT * FROM `products` ORDER BY id DESC") or die('query failed');
if(mysqli_num_rows($select_products) > 0){
while($product = mysqli_fetch_assoc($select_products)){
?>
<div class="box">
<div class="price">Rs-<?php echo $product['price']; ?>/-</div>
<div class="category">Category: <?php echo $product['category']; ?></div>

<!-- Image Carousel -->
<div class="carousel" id="carousel-<?php echo $product['id']; ?>">
  <div class="carousel-container">
    <?php if(!empty($product['image'])): ?>
    <div class="carousel-slide">
      <img src="uploaded_img/<?php echo $product['image']; ?>" alt="">
    </div>
    <?php endif; ?>
    

    <?php for($i = 2; $i <= 5; $i++): 
      $imgField = "image$i";
      if(!empty($product[$imgField])):
    ?>
    <div class="carousel-slide">
      <img src="uploaded_img/<?php echo $product[$imgField]; ?>" alt="">
    </div>
    <?php 
      endif;
    endfor; ?>
  </div>
  
  <?php
  // Count how many images this product has
  $imageCount = 1; // Start with 1 for the main image
  for($i = 2; $i <= 5; $i++) {
    $imgField = "image$i";
    if(!empty($product[$imgField])) {
      $imageCount++;
    }
  }
  
  // Only show carousel controls if there's more than one image
  if($imageCount > 1):
  ?>
  <div class="carousel-arrow prev" onclick="moveSlide(<?php echo $product['id']; ?>, -1); event.stopPropagation();">
    <i class="fas fa-chevron-left"></i>
  </div>
  <div class="carousel-arrow next" onclick="moveSlide(<?php echo $product['id']; ?>, 1); event.stopPropagation();">
    <i class="fas fa-chevron-right"></i>
  </div>
  
  <div class="carousel-dots">
    <?php for($i = 0; $i < $imageCount; $i++): ?>
    <div class="carousel-dot <?php echo $i === 0 ? 'active' : ''; ?>" 
         onclick="goToSlide(<?php echo $product['id']; ?>, <?php echo $i; ?>); event.stopPropagation();"></div>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
</div>

<div class="name"><?php echo $product['name']; ?></div>
<div class="details"><?php echo $product['details']; ?></div>
<div class="extra">Size: <?php echo $product['size']; ?></div>
<div class="extra">Color: <?php echo $product['color']; ?></div>

<a href="admin_update_product.php?update=<?php echo $product['id']; ?>" class="option-btn" onclick="event.stopPropagation();">Update</a>
<a href="admin_products.php?delete=<?php echo $product['id']; ?>" class="delete-btn" onclick="return confirm('Delete this product?'); event.stopPropagation();">Delete</a>
</div>
<?php
}
} else {
echo '<p class="empty">No products added yet!</p>';
}
?>
</div>
</section>

<script>
// Store current slide index for each carousel
const carouselStates = {};

// Make update and delete buttons always work
document.addEventListener('DOMContentLoaded', function() {
  // Make sure links work
  const updateButtons = document.querySelectorAll('.option-btn');
  updateButtons.forEach(button => {
    button.addEventListener('click', function(event) {
      // Ensure the click isn't blocked
      event.stopPropagation();
      // Navigate to the href
      window.location.href = this.getAttribute('href');
    });
  });
});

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