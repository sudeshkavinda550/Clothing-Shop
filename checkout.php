<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
   exit;
}

if(isset($_POST['order'])){

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    // Fix: check if number exists in POST to avoid undefined key
    $number = isset($_POST['number']) ? mysqli_real_escape_string($conn, $_POST['number']) : '';
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $method = mysqli_real_escape_string($conn, $_POST['method']);
    $address = mysqli_real_escape_string($conn, 'flat no. '. $_POST['flat'].', '. $_POST['street'].', '. $_POST['city']);
    $placed_on = date('d-M-Y');

    $cart_total = 0;
    $cart_products = [];

    $cart_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
    if(mysqli_num_rows($cart_query) > 0){
        while($cart_item = mysqli_fetch_assoc($cart_query)){
            // Include color and size with product name in cart_products array
            $cart_products[] = $cart_item['name'] 
                . ' (Color: ' . $cart_item['color'] . ', Size: ' . $cart_item['size'] . ') x ' 
                . $cart_item['quantity'];
            $sub_total = ($cart_item['price'] * $cart_item['quantity']);
            $cart_total += $sub_total;
        }
    }

    $total_products = implode(', ', $cart_products);
    // Escape total_products for safe SQL query
    $total_products_safe = mysqli_real_escape_string($conn, $total_products);

    $order_query = mysqli_query($conn, "SELECT * FROM `orders` WHERE name = '$name' AND number = '$number' AND email = '$email' AND method = '$method' AND address = '$address' AND total_products = '$total_products_safe' AND total_price = '$cart_total'") or die('query failed');

    if($cart_total == 0){
        $message[] = 'your cart is empty!';
    }elseif(mysqli_num_rows($order_query) > 0){
        $message[] = 'order placed already!';
    }else{
        mysqli_query($conn, "INSERT INTO `orders`(user_id, name, number, email, method, address, total_products, total_price, placed_on) VALUES('$user_id', '$name', '$number', '$email', '$method', '$address', '$total_products_safe', '$cart_total', '$placed_on')") or die('query failed');
        mysqli_query($conn, "DELETE FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
        $message[] = 'order placed successfully!';
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8" />
   <meta http-equiv="X-UA-Compatible" content="IE=edge" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <title>checkout</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

   <!-- custom admin css file link  -->
   <link rel="stylesheet" href="css/style.css" />
</head>
<body>

<?php @include 'header.php'; ?>

<section class="heading">
    <h3>checkout order</h3>
</section>

<section class="display-order">
    <?php
        $grand_total = 0;
        $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'") or die('query failed');
        if(mysqli_num_rows($select_cart) > 0){
            while($fetch_cart = mysqli_fetch_assoc($select_cart)){
                $total_price = ($fetch_cart['price'] * $fetch_cart['quantity']);
                $grand_total += $total_price;
    ?>
    <p>
        <?php echo htmlspecialchars($fetch_cart['name']); ?>
        <span>
            (Color: <?php echo htmlspecialchars($fetch_cart['color']); ?>,
            Size: <?php echo htmlspecialchars($fetch_cart['size']); ?>,
            Rs-<?php echo $fetch_cart['price']; ?>/- x <?php echo $fetch_cart['quantity']; ?>)
        </span>
    </p>
    <?php
            }
        }else{
            echo '<p class="empty">your cart is empty</p>';
        }
    ?>
    <div class="grand-total">grand total : <span>Rs-<?php echo $grand_total; ?>/-</span></div>
</section>

<section class="checkout">

    <form action="" method="POST">

        <h3>place your order</h3>

        <div class="flex">
            <div class="inputBox">
                <span>your name :</span>
                <input type="text" name="name" placeholder="enter your name" required />
            </div>
            
            <div class="inputBox">
                <span>your phone number :</span>
                <input type="tel" name="number" placeholder="enter your phone number" required />
            </div>

            <div class="inputBox">
                <span>your email :</span>
                <input type="email" name="email" placeholder="enter your email" required />
            </div>
            <div class="inputBox">
                <span>payment method :</span>
                <select name="method" required>
                    <option value="cash on delivery">cash on delivery</option>
                    <option value="credit card">credit card</option>
                </select>
            </div>
            <div class="inputBox">
                <span>address line 01 :</span>
                <input type="text" name="flat" placeholder="" required />
            </div>
            <div class="inputBox">
                <span>address line 02 :</span>
                <input type="text" name="street" placeholder="e.g. street name" required />
            </div>
            <div class="inputBox">
                <span>city :</span>
                <input type="text" name="city" placeholder="" required />
            </div>
            
        </div>

        <input type="submit" name="order" value="order now" class="btn" />

    </form>

</section>

<?php @include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>
