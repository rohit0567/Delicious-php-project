<style>
    body{
background:#f5f5f5;
font-family:Arial;
}

.cart-container{
max-width:400px;
margin:auto;
padding-top:20px;
}

.cart-item{
display:flex;
background:white;
padding:10px;
border-radius:10px;
margin-bottom:15px;
box-shadow:0 3px 8px rgba(0,0,0,0.1);
align-items:center;
}

.food-img{
width:70px;
height:70px;
border-radius:10px;
margin-right:10px;
object-fit:cover;
}

.food-details{
flex:1;
}

.price{
color:#ff5722;
font-weight:bold;
margin-bottom:5px;
}

.qty-box{
display:flex;
align-items:center;
}

.qty-btn{
width:30px;
height:30px;
border:none;
background:#ff5722;
color:white;
border-radius:5px;
margin:0 5px;
}

.total-section{
background:white;
padding:15px;
border-radius:10px;
text-align:center;
box-shadow:0 3px 8px rgba(0,0,0,0.1);
}

.checkout-btn{
width:100%;
padding:10px;
background:#28a745;
border:none;
color:white;
border-radius:5px;
margin-top:10px;
}
</style>
<?php
$total = 0;

if(isset($_SESSION['cart'])){

foreach($_SESSION['cart'] as $key => $item){

$total += $item['price'];
?>

<div class="cart-item">

<img src="<?php echo $item['img']; ?>" class="food-img">

<div class="food-details">

<h6><?php echo $item['name']; ?></h6>

<p class="price">₹<?php echo $item['price']; ?></p>

<a href="index.php?remove=<?php echo $key; ?>" class="btn btn-danger btn-sm">Remove</a>

</div>
</div>


<?php
}
}
?>
<div class="total-section">
<h5>Total ₹<?php echo $total; ?></h5>
<button class="checkout-btn">Checkout</button>
</div>

