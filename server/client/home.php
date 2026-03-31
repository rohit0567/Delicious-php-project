<style>
    body{
        background: linear-gradient(135deg, #ff7e5f, #feb47b);
        height:100vh;
    }
    .img-class{
        width:300px;
        height:300px;
        z-index: 1;
        border-radius:50%;
        margin-top: -240px;
        margin-right: 100px;
    }
    .img-class1{
        width:300px;
        height:300px;
        z-index: 1;
        border-radius:50%;
        margin-left: 120px;
        /* margin-top: -240px; */
        /* margin-right: 100px; */
    }
    .inline-img{
        width: 150px;
        height: 150px;
        border-radius:50%;
        margin: 10px;
        display: inline-block;
        justify-content: space-evenly;        
    }
    p{
        display: inline-block;
        margin: 35px;
        font-size: 17px;
        color: #333;
    }
    .dish-name{
        /* margin-left: 320px; */
        margin-top: 20px;
        color: #333;
        display:block;
        align-items: center;
        justify-content: center;
        text-align: center;

    }
     .carousel-control-prev-icon,
     .carousel-control-next-icon {
        background-color: rgba(0, 0, 0, 0.5);
        border-radius: 50%;
    }


</style>

<div style=" padding:20px; margin-top:50px; margin-left:100px;" >
<h2  >DISCOVER MEALS THAT <br>
    MATCH YOUR TASTE,<br>
    DELIVERED FAST <br>
</h2>
<h6>
    ORDER FROM A Variety of meals with clear <br>
    ingredients, calorie details , and  honest  <br>
    reviews - all in one place 
</h6>
<button class="btn btn-primary mt-3 ">Order</button>
<a href="?menu=true" style="text-decoration:none;"><button class="btn active mt-3" >Explore Menu</button></a>
<img src="./public/img/dish2.jfif" class="float-end img-class" alt="">

</div>
<img src="./public/img/dish1.jpg" class="inline-img">
<img src="./public/img/dish2.jfif" class="inline-img">
<img src="./public/img/dish3.jfif" class="inline-img">
<img src="./public/img/dish4.avif" class="inline-img">
<img src="./public/img/dish5.avif" class="inline-img">
<img src="./public/img/dish6.avif" class="inline-img">
<img src="./public/img/cold-drink.avif" class="inline-img">
<p>Main Dishes</p>
<p>Protien Dishes</p>
<p>Salad Dishes</p>
<p style="margin-left: 50px;">Sushi Dishes</p>
<p style="margin-left: 50px;">Burger</p>
<p style="margin-left: 80px;">Fruit Juice</p>
<p style="margin-left: 70px;">Cold Drink</p>

<!-- <img src="./public/img/dish2.jfif" class="float-start img-class1" alt=""> -->
 <h2 style="text-align: center; margin-top: 50px; margin-bottom: 30px;"> <i>TOP DISHES IN YOUR AREA</i></h2>
<div id="carouselExampleRide" class="carousel slide" data-bs-ride="true">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="./public/img/dish1.jpg" class="float-start img-class1" alt="...">
      <h4 class="dish-name mt-5">A Star Restaurant</h4>
      <h5 class="dish-name">Delicious Meals</h5>
       <h5 class="dish-name">Best Quality Food</h5>
       <h5 class="dish-name"> only 100 rupee</h5>
    </div>
    <div class="carousel-item">
      <img src="./public/img/dish2.jfif" class="float-start img-class1" alt="...">
        <h4 class="dish-name mt-5">A Star Restaurant</h4>
      <h5 class="dish-name">Delicious Meals</h5>
       <h5 class="dish-name">Best Quality Food</h5>
       <h5 class="dish-name"> only 100 rupee</h5>
    </div>
    <div class="carousel-item">
      <img src="./public/img/dish3.jfif" class="float-start img-class1" alt="...">
        <h4 class="dish-name mt-5">A Star Restaurant</h4>
      <h5 class="dish-name">Delicious Meals</h5>
       <h5 class="dish-name">Best Quality Food</h5>
       <h5 class="dish-name"> only 100 rupee</h5>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleRide" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleRide" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
<footer style="background-color: #333; color: white; text-align: center; padding: 20px; margin-top: 50px;">
    <div class="footer-content" style="max-width: 800px; margin: 0 auto;">
        <p  style="color: white; " >&copy; 2024 Delicious. All rights reserved.</p><br>
        <p  style="color: white; "> rate us </p><br>
        Company <br>
        About Us <br>  
        Careers <br>
        Team <br>
        <p style="margin: 0;">
            <a href="?contact=true" style="color: white; text-decoration: none;"> <br>Contact us <br> Help <br> </a>
        </p>
    </div>

</footer>

