<?php
session_start();
if(!isset($_SESSION['message'])){
    header('Location:../login.php');
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DziDzi Shop</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" rel="stylesheet">                    
    <link rel="stylesheet" href="../css/style.css">
    
</head>
<body>
   
<header>
    <a href="index.php" class="logo"><i class="fas fa-utensils"></i>dzidzi</a>

    <nav class="navbar">
        <a class="active" href="#home">Home</a>
        <a href="#dishes">Dishes</a>
        <a href="#about">about</a>
        <a href="#menu">Menu</a>
        <a href="#restaurant">restaurants</a>
        <a href="#review">Review</a>
        <a href="#order">Order</a>

    </nav>

  
</nav>
<form method="get" action="search.php">
    <label for="search-input"></label>
    <input type="text" placeholder="search here..." name="query" id="search-input">
    <button type="submit">Search</button>
</form>

<div class="start">
    <a href="login.html" class="get-started-btn">Logout</a> 



</div>


    <div class="icons">
        <i class="fas fa-bars" id="menu-bars"></i>
        <i class="fas fa-shopping-cart" id="bars"><span>0</span></i> 

       

    </div>

    
</header>

<form action="" id="search-form">
    <input type="search" placeholder="search here..." name="" id="search-box">
    <label for="search-box" class="fas fa-search"></label>
    <i class="fas fa-times" id="close" ></i>
</form>


    <section class="profile" >
         <div class="page">
                <img src="Food Pictures/dan-gold-4_jhDO54BYg-unsplash.jpg" 
                width="250px" height="200px" alt="">
                    <div>
                      <h4>Rudhan Food Joint</h4>
                      <small>Takoradi</small>
                      <h5>Contact: 0246157495</h5>
                      <h5>Email: rudhan524@yahoo.com</h5>
                    </div>        
        </div>
        <div class="details">
            <h3>Region: <span>Western</span></h3>
            <h3>Address: <span>Takoradi New-Site</span></h3>
            <h3>Branches: <span>2</span></h3>
            <h3>City: <span>Takoradi</span></h3>
            <h3>Working Hours: <span>Mon - Sat</span></h3>
        </div>
      <div>

        <div class="container">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3645.2374206709083!2d-1.7610069508699657!3d4.912962551713131!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xfe779d8e9d6f993%3A0xd33543183df6b6f9!2sAcalema%20Food%20joint%20%26%20Bar!5e0!3m2!1sen!2sgh!4v1678670550881!5m2!1sen!2sgh" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>


    </section>

    <section class="photo">
        
     <h1 class="heading">Our Restaurant</h1>
            
            <div class="photos">
            
                <img src="Do-oMT3XoAAhk3G.jpg" alt="photos">
                <img src="home-3.jpg" alt="photos">
                <img src="image.jpg" alt="photos">
                <img src="image1.webp" alt="photos">
                <img src="on-the-patio-july-2019.jpg" alt="photos">
                <img src="img_7833ghanas-shito_.jpg" alt="photos">
               
             </div>
         
   

    </section>

    
<section class="dishes" id="dishes">

    <h3 class="sub-heading">Our Dishes</h3>
    <h1 class="heading">Available Foods</h1>

    <div class="box-container">

        <div class="box">
            <a href="#" class="fas fa-heart"></a>
            <a href="#" class="fas fa-eye"></a>
            <img src="Food Pictures/BankuTilapia.png" width="400" height="330" alt="">
            <h3> Teasty Food</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <span>Gh$40.00</span>
            <a href="login.html" class="btn" id="Add to Cart">Add to Cart</a>
        </div>
        
        <div class="box"> 
            <a href="#" class="fas fa-heart"></a>
            <a href="#" class="fas fa-eye"></a>
            <img src="Food Pictures/beans1.jpg" width="400" height="315" alt="">
            <h3> Teasty Food</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <span>Gh$20.00</span>
            <a href="login.html" class="btn" id="Add to Cart">Add to Cart</a>
        </div>
        
        <div class="box">
            <a href="#" class="fas fa-heart"></a>
            <a href="#" class="fas fa-eye"></a>
            <img src="Food Pictures/kenkey.jpg" width="400" height="300" alt="">
            <h3> Teasty Food</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <span>Gh$45.00</span>
            <a href="login.html" class="btn" id="Add to Cart">Add to Cart</a>
        </div>
        
        <div class="box">
            <a href="#" class="fas fa-heart"></a>
            <a href="#" class="fas fa-eye"></a>
            <img src="Food Pictures/plantain.jpg" width="420" height="320" alt="">
            <h3> Teasty Food</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <span>Gh$35.00</span>
            <a href="login.html" class="btn" id="Add to Cart">Add to Cart</a>
        </div>
        <div class="box">
            <a href="#" class="fas fa-heart"></a>
            <a href="#" class="fas fa-eye"></a>
            <img src="Food Pictures/coffee and cookies.jpg" width="420" height="300" alt="">
            <h3> Teasty Food</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
       
            </div>
            <span>$Gh20.00</span>
            <a href="login.html" class="btn" id="Add to Cart">Add to Cart</a>
        </div>
        <div class="box">
            <a href="#" class="fas fa-heart"></a>
            <a href="#" class="fas fa-eye"></a>
            <img src="Food Pictures/pizzaDifference.jpg" width="440" height="280" alt="">
            <h3> Teasty Food</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <span>$Gh110.00</span>
            <a href="login.html" class="btn" id="Add to Cart">Add to Cart</a>
        </div>
        <div class="box">
            <a href="#" class="fas fa-heart"></a>
            <a href="#" class="fas fa-eye"></a>
            <img src="Food Pictures/alison-marras-GyV6SL_fKsI-unsplash.jpg" width="420" height="300" alt="">
            <h3> Teasty Food</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <span>Gh$36.00</span>
            <a href="login.html" class="btn" id="Add to Cart">Add to Cart</a>
        </div>
        <div class="box">
            <a href="#" class="fas fa-heart"></a>
            <a href="#" class="fas fa-eye"></a>
            <img src="Food Pictures/BankuTilapia.png" width="400" height="330" alt="">
            <h3> Teasty Food</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <span>Gh$60.00</span>
            <a href="login.html" class="btn" id="Add to Cart">Add to Cart</a>
        </div>
        <div class="box">
            <a href="#" class="fas fa-heart"></a>
            <a href="#" class="fas fa-eye"></a>
            <img src="Food Pictures/kenkey.jpg" width="400" height="300" alt="">
            <h3> Teasty Food</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <span>Gh$30.00</span>
            <a href="login.html" class="btn" id="Add to Cart">Add to Cart</a>
        </div>

    </div>
</section>



<section class="review" id="review">

    <h3 class="sub-heading">Customer's Review</h3>
    <h1 class="heading">What do they say?</h1>

    <div class="swiper mySwiper review-slider">

        <div class="swiper-wrapper wrapper">

            <div class="swiper-slide slide">
                <i class="fas fa-quote-right"></i>

                <div class="user">
                    <img src="Food Pictures/photo_2021-03-03_03-19-49.jpg" width="330" height="280" alt="">

                    <div class="user-info">
                        <h3>Nana Yaa</h3>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>

                    </div>
                </div>
                <p>The only place i trust to get food online. I'm not only amazed by their delivery service but the quality
                    and affordable food they sell here.</p>
            </div>
            <div class="swiper-slide slide">
                <i class="fas fa-quote-right"></i>

                <div class="user">
                    <img src="Food Pictures/photo_2021-03-03_03-19-49.jpg" width="330" height="280" alt="">

                    <div class="user-info">
                        <h3>Nana Yaa</h3>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>

                    </div>
                </div>
                <p>The only place i trust to get food online. I'm not only amazed by their delivery service but the quality
                    and affordable food they sell here.</p>
            </div>
            <div class="swiper-slide slide">
                <i class="fas fa-quote-right"></i>

                <div class="user">
                    <img src="Food Pictures/photo_2021-03-03_03-19-49.jpg" width="330" height="280" alt="">

                    <div class="user-info">
                        <h3>Nana Yaa</h3>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>

                    </div>
                </div>
                <p>The only place i trust to get food online. I'm not only amazed by their delivery service but the quality
                    and affordable food they sell here.</p>
            </div>
            <div class="swiper-slide slide">
                <i class="fas fa-quote-right"></i>

                <div class="user">
                    <img src="Food Pictures/photo_2021-03-03_03-19-49.jpg" width="330" height="280" alt="">

                    <div class="user-info">
                        <h3>Nana Yaa</h3>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>

                    </div>
                </div>
                <p>The only place i trust to get food online. I'm not only amazed by their delivery service but the quality
                    and affordable food they sell here.</p>
            </div>
            <div class="swiper-slide slide">
                <i class="fas fa-quote-right"></i>

                <div class="user">
                    <img src="Food Pictures/photo_2021-03-03_03-19-49.jpg" width="330" height="280" alt="">

                    <div class="user-info">
                        <h3>Nana Yaa</h3>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>

                    </div>
                </div>
                <p>The only place i trust to get food online. I'm not only amazed by their delivery service but the quality
                    and affordable food they sell here.</p>
            </div>
            <div class="swiper-slide slide">
                <i class="fas fa-quote-right"></i>

                <div class="user">
                    <img src="Food Pictures/photo_2021-03-03_03-19-49.jpg" width="330" height="280" alt="">

                    <div class="user-info">
                        <h3>Nana Yaa</h3>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>

                    </div>
                </div>
                <p>The only place i trust to get food online. I'm not only amazed by their delivery service but the quality
                    and affordable food they sell here.</p>
            </div>
           
        </div>
    </div>

</section>





















<script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>

<script src="../javascript/script.js"></script>

<script src="javascript/paymentcart.js"></script>
<script src="javascript/cart.js"></script>
</body>
</html>