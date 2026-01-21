<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
   exit;
}

if(isset($_POST['add_to_cart'])){

    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $product_size = $_POST['product_size'] ?? '';
    $product_color = $_POST['product_color'] ?? '';
    $product_quantity = 1;

    // Validate size and color are selected
    if(empty($product_size) || empty($product_color)) {
        $message[] = 'Please select size and color before adding to cart';
    } else {

        $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
        $product_size = isset($_POST['product_size']) ? mysqli_real_escape_string($conn, $_POST['product_size']) : '';
        $product_color = isset($_POST['product_color']) ? mysqli_real_escape_string($conn, $_POST['product_color']) : '';
        
        $check_cart_numbers = mysqli_query($conn, 
            "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id = '$user_id' AND size = '$product_size' AND color = '$product_color'"
        ) or die('query failed');
        

        if(mysqli_num_rows($check_cart_numbers) > 0){
            $message[] = 'Product already added to cart with selected size and color';
        } else {

            $check_wishlist_numbers = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');

            if(mysqli_num_rows($check_wishlist_numbers) > 0){
                mysqli_query($conn, "DELETE FROM `wishlist` WHERE name = '$product_name' AND user_id = '$user_id'") or die('query failed');
            }

            mysqli_query($conn, "INSERT INTO `cart`(user_id, pid, name, price, quantity, image, size, color) VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_quantity', '$product_image', '$product_size', '$product_color')") or die('query failed');

            // Redirect to cart page after successful add
            header('Location: cart.php');
            exit;
        }
    }
}

if(isset($_GET['delete'])){
    $delete_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM `wishlist` WHERE id = '$delete_id'") or die('query failed');
    header('location:wishlist.php');
    exit;
}

if(isset($_GET['delete_all'])){
    mysqli_query($conn, "DELETE FROM `wishlist` WHERE user_id = '$user_id'") or die('query failed');
    header('location:wishlist.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Wishlist</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php @include 'header.php'; ?>

<section class="heading">
    <h3>Your Wishlist</h3>
</section>

<?php
// Display messages if any
if(isset($message)){
    foreach($message as $msg){
        echo '<p class="message">'.htmlspecialchars($msg).'</p>';
    }
}
?>

<section class="wishlist">

    <h1 class="title">Products Added</h1>

    <div class="box-container">

    <?php
        $grand_total = 0;
        $select_wishlist = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE user_id = '$user_id'") or die('query failed');
        if(mysqli_num_rows($select_wishlist) > 0){
            while($fetch_wishlist = mysqli_fetch_assoc($select_wishlist)){
                // Fetch available sizes and colors for this product
                $product_id = $fetch_wishlist['pid'];
                $product_query = mysqli_query($conn, "SELECT size, color FROM `products` WHERE id = '$product_id'") or die('query failed');
                $product_data = mysqli_fetch_assoc($product_query);

                $sizes = [];
                $colors = [];
                if ($product_data) {
                    $sizes = isset($product_data['size']) ? explode(',', $product_data['size']) : [];
                    $colors = isset($product_data['color']) ? explode(',', $product_data['color']) : [];
                }
    ?>
    <form action="" method="POST" class="box" onsubmit="return validateForm(this);">
        <a href="wishlist.php?delete=<?php echo $fetch_wishlist['id']; ?>" class="fas fa-times" onclick="return confirm('Delete this from wishlist?');"></a>
        <a href="view_page.php?pid=<?php echo $fetch_wishlist['pid']; ?>" class="fas fa-eye"></a>
        <img src="uploaded_img/<?php echo htmlspecialchars($fetch_wishlist['image']); ?>" alt="" class="image">
        <div class="name"><?php echo htmlspecialchars($fetch_wishlist['name']); ?></div>
        <div class="price">Rs-<?php echo htmlspecialchars($fetch_wishlist['price']); ?>/-</div>

        <!-- Hidden fields -->
        <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($fetch_wishlist['pid']); ?>">
        <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($fetch_wishlist['name']); ?>">
        <input type="hidden" name="product_price" value="<?php echo htmlspecialchars($fetch_wishlist['price']); ?>">
        <input type="hidden" name="product_image" value="<?php echo htmlspecialchars($fetch_wishlist['image']); ?>">

        <!-- Select Size -->
        <label for="size">Size:</label>
        <select name="product_size" required>
            <option value="" disabled selected>Select size</option>
            <?php
            foreach($sizes as $size){
                $s = trim($size);
                if($s != '') {
                    echo '<option value="'.htmlspecialchars($s).'">'.htmlspecialchars($s).'</option>';
                }
            }
            ?>
        </select>

        <!-- Select Color -->
        <label for="color">Color:</label>
        <select name="product_color" required>
            <option value="" disabled selected>Select color</option>
            <?php
            foreach($colors as $color){
                $c = trim($color);
                if($c != '') {
                    echo '<option value="'.htmlspecialchars($c).'">'.htmlspecialchars($c).'</option>';
                }
            }
            ?>
        </select>

        <input type="submit" value="Add to Cart" name="add_to_cart" class="btn">
        
    </form>
    <?php
    $grand_total += $fetch_wishlist['price'];
        }
    }else{
        echo '<p class="empty">Your wishlist is empty</p>';
    }
    ?>
    </div>

    <div class="wishlist-total">
        <p>Grand total : <span>Rs-<?php echo $grand_total; ?>/-</span></p>
        <a href="shop.php" class="option-btn">Continue Shopping</a>
        <a href="wishlist.php?delete_all" class="delete-btn <?php echo ($grand_total > 1)?'':'disabled' ?>" onclick="return confirm('Delete all from wishlist?');">Delete All</a>
    </div>

</section>

<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

<script>
// Optional client-side validation for selects before submitting form
function validateForm(form) {
    const size = form.querySelector('select[name="product_size"]').value;
    const color = form.querySelector('select[name="product_color"]').value;
    if(size === "" || color === "") {
        alert('Please select size and color before adding to cart.');
        return false;
    }
    return true;
}
</script>

</body>
</html>
