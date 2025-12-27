
<?php
session_start();
if(!isset($_SESSION['message'])){
    header('Location:login.php');
    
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
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>
    
</head>
<body>
   
<header>
    <a href="index.php" class ="logo"><i class="fas fa-utensils"></i>dzidzi</a>

    <nav class="navbar">
        <a class="active" href="#home">Home</a>
        <a href="#dishes">Dishes</a>
        <a href="#about">about</a>
        <a href="#menu">Menu</a>
        <a href="#restaurant">restaurants</a>
        <a href="#review">Review</a>
        <a href="#order">Order</a>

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

<form action="" id="shoppi-form">
   
<div class="products-container">
    <div class="product-header">
        <h5 class="product-title">Product</h5>
        <h5 class="price">Price</h5>
        <h5 class="quantity">Quantity</h5>
        <h5 class="total">Total</h5>
    </div>
    <div class="products">

    </div>
</div>
    <i class="fas fa-times" id="close" ></i>
</form>

<section class="home" id="home">
    <div class=" swiper mySwiper home-slider">
        <div class="swiper-wrapper wrapper">

            <div class="swiper-slide slide">
                <div class="content">
                    <span> Special Dish</span>
                    <h3>Banku and Tilapia</h3>
                    <p>Banku and Grilled Tilapia with (shito,Green and Red) pepper</p>
                    <a class="cart-btn btn cart" id="Add to Cart">Add to Cart</a>
                </div>
                <div class="image">
                    <img src="Food Pictures/Banku.jpg" alt="">
                </div>
            </div>
            <div class="swiper-slide slide">
                <div class="content">
                    <span> Special Dish</span>
                    <h3>Jollof Rice</h3>
                    <p>The Best Jollof Combo in Town</p>
                    <a class="cart-btn btn cart" id="Add to Cart">Add to Cart</a>
                </div>
                <div class="image">
                    <img src="Food Pictures/BankuTilapia.png" width="640" height="540" alt="">
                </div>
            </div>
            <div class="swiper-slide slide">
                <div class="content">
                    <span> Special Dish</span>
                    <h3>Plantain with Cabbage Stew</h3>
                    <p>Delicious Plantain with cabbage stew(Koobi and egg)</p>
                    <a class="cart-btn btn cart" id="Add to Cart">Add to Cart</a>
                </div>
                <div class="image">
                    <img src="Food Pictures/plantain2.jpg" width="640" height="570"  alt="">
                </div>
            </div>
            <div class="swiper-slide slide">
                <div class="content">
                    <span> Special Dish</span>
                    <h3>Jollof Rice</h3>
                    <p>The Best Jollof Combo in Town</p>
                    <a class="cart-btn btn cart" id="Add to Cart">Add to Cart</a>

                </div>
                <div class="image">
                    <img src="Food Pictures/jollof-rice.jpg" width="640" height="560" alt="">
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
    </div>

</section>

<section class="dishes" id="dishes">

    <h3 class="sub-heading">Our Dishes</h3>
    <h1 class="heading">Popular Dishes</h1>

    <div class="box-container">

        <div class="box">
            <a href="#" class="fas fa-heart"></a>
            <a href="#" class="fas fa-eye"></a>
            <img src="Food Pictures/BankuTilapia.png"  alt="">
            <h3> Banku and Tilapia</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <span>Gh$40.00</span>
            <a class="cart-btn btn cart1" id="Add to Cart">Add to Cart</a>
        </div>
        
        <div class="box"> 
            <a href="#" class="fas fa-heart"></a>
            <a href="#" class="fas fa-eye"></a>
            <img src="Food Pictures/beans1.jpg"  alt="">
            <h3> Beans with Fried Plantain</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <span>Gh$20.00</span>
            <a class="cart-btn btn cart2" id="Add to Cart">Add to Cart</a>
        </div>
        
        <div class="box">
            <a href="#" class="fas fa-heart"></a>
            <a href="#" class="fas fa-eye"></a>
            <img src="Food Pictures/kenkey.jpg"  alt="">
            <h3>  Kenkey with Fried Fish</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <span>Gh$45.00</span>
            <a class="cart-btn btn cart3" id="Add to Cart">Add to Cart</a>
        </div>
        
        <div class="box">
            <a href="#" class="fas fa-heart"></a>
            <a href="#" class="fas fa-eye"></a>
            <img src="Food Pictures/plantain.jpg" alt="">
            <h3>  Plantain with Kontomire</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <span>Gh$35.00</span>
            <a class="cart-btn btn cart4" id="Add to Cart">Add to Cart</a>
        </div>
        <div class="box">
            <a href="#" class="fas fa-heart"></a>
            <a href="#" class="fas fa-eye"></a>
            <img src="Food Pictures/coffee and cookies.jpg" alt="">
            <h3> Teasty Coffee And Cookies</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>

       
            </div>
            <span>$Gh20.00</span>
            <a class="cart-btn btn cart5" id="Add to Cart">Add to Cart</a>
        </div>
        <div class="box">
            <a href="#" class="fas fa-heart"></a>
            <a href="#" class="fas fa-eye"></a>
            <img src="Food Pictures/pizzaDifference.jpg"  alt="">
            <h3>  Pizza</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <span>$Gh110.00</span>
            <a class="cart-btn btn cart6" id="Add to Cart">Add to Cart</a>
        </div>
        <div class="box">
            <a href="#" class="fas fa-heart"></a>
            <a href="#" class="fas fa-eye"></a>
            <img src="Food Pictures/alison-marras-GyV6SL_fKsI-unsplash.jpg"  alt="">
            <h3>  Full Roasted Checken</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <span>Gh$136.00</span>
            <a class="cart-btn btn cart7" id="Add to Cart">Add to Cart</a>
        </div>
        <div class="box">
            <a href="#" class="fas fa-heart"></a>
            <a href="#" class="fas fa-eye"></a>
            <img src="Food Pictures/BankuTilapia.png" alt="">
            <h3> Tilapia </h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <span>Gh$60.00</span>
            <a class="cart-btn btn cart8" id="Add to Cart">Add to Cart</a>
        </div>
        <div class="box">
            <a href="#" class="fas fa-heart"></a>
            <a href="#" class="fas fa-eye"></a>
            <img src="Food Pictures/kenkey.jpg" alt="">
            <h3> Ga Kenkey</h3>
            <div class="stars">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star-half-alt"></i>
            </div>
            <span>Gh$30.00</span>
            <a class="cart-btn btn cart9" id="Add to Cart">Add to Cart</a>
        </div>

    </div>
</section>

<section class="about" id="about">
    <h3 class="sub-heading">About us</h3>
    <h1 class="heading">Why Choose us?</h1>

    <div class="row">
        <div class="image">
            <img src="Food Pictures/spices-3840x2160-pepper-4k-16049.jpg" width="600" height="430" alt="">

        </div>
        <div class="content">
            <h3>Most Trusted Food Service Nationwide</h3>
            <p> DziDzi is a game-changer in this fast-paced world we live in today. 
                With busy work schedules and limited time, people often turn to food delivery services 
                to satisfy their hunger cravings without leaving the comfort of their home or office. 
                This company offers a wide variety of cuisine options and ensures timely 
                delivery of hot and fresh meals to their customers. We also provide an easy-to-use online 
                platform or app for ordering food, with transparent pricing and reliable customer support. 
                Our food delivery companies have a strong network of restaurants and delivery partners, 
                allowing them to offer speedy delivery and exceptional customer service. With the convenience 
                and efficiency they offer, food delivery companies have become an integral part of modern-day
                 dining experiences.</p>
                 <div class="icons-container">
                    <div class="icons">
                        <i class="fas fa-shipping-fast"></i>
                        <span>Free delivery</span>
                    </div>
                    <div class="icons">
                        <i class="fas fa-dollar-sign"></i>
                        <span>Easy Payment</span>
                    </div>
                    <div class="icons">
                        <i class="fas fa-headset"></i>
                        <span>24/7 Service</span>
                    </div>
                   
                 </div>
                 <a href="login.php"> <div class="btn">Learn More</div> </a>
        </div>
    </div>

</section>

<section class="menu" id="menu">
    <h3 class="sub-heading">Our Menu</h3>
    <h1 class="heading">Today's Speciality</h1>

    <div class="box-container">

        <div class="box">
            <div class="image">
                <img src="Food Pictures/milk-shake-3840x2160-drinks-cocktail-summer-sun-fruit-pineapple-431.jpg" width="600" height="430" alt="" >
                <a href="#" class="fas fa-heart"></a>
                
            </div>
            <div class="content">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                </div>
                <h3>Delicious Food</h3>
                <p>Milk shake drinks/ Coketail summer sun fruit pineapple</p>
                <span class="price">$18.66</span>
                <a class="cart-btn btn cart" id="Add to Cart">Add to Cart</a>



                </div>
            </div>
            <div class="box">
                <div class="image">
                    <img src="Food Pictures/pizzaF1.jpg" width="600" height="430" alt="" >
                    <a href="#" class="fas fa-heart"></a>
                    
                </div>
                <div class="content">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3>Delicious Food</h3>
                    <p>Milk shake drinks/ Coketail summer sun fruit pineapple</p>
                    <span class="price">$18.66</span>
                    <a class="cart-btn btn cart" id="Add to Cart">Add to Cart</a>
    
                    </div>
                </div>
                <div class="box">
                    <div class="image">
                        <img src="Food Pictures/victoria-shes-UC0HZdUitWY-unsplash.jpg" width="500" height="380" alt="" >
                        <a href="#" class="fas fa-heart"></a>
                        
                    </div>
                    <div class="content">
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <h3>Delicious Food</h3>
                        <p>Milk shake drinks/ Coketail summer sun fruit pineapple</p>
                        <span class="price">$18.66</span>
                        <a class="cart-btn btn cart" id="Add to Cart">Add to Cart</a>

        
                        </div>
                    </div>
                    <div class="box">
                        <div class="image">
                            <img src="Food Pictures/victoria-shes-UC0HZdUitWY-unsplash.jpg" width="500" height="380" alt="" >
                            <a href="#" class="fas fa-heart"></a>
                            
                        </div>
                        <div class="content">
                            <div class="stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                                 </div>
                                    <h3>Delicious Food</h3>
                                    <p>Milk shake drinks/ Coketail summer sun fruit pineapple</p>
                                    <span class="price">$18.66</span>
                                    <a class="cart-btn btn cart" id="Add to Cart">Add to Cart</a>

                             </div>
                         </div>
                         <div class="box">
                            <div class="image">
                                <img src="Food Pictures/milk-shake-3840x2160-drinks-cocktail-summer-sun-fruit-pineapple-431.jpg" width="600" height="430" alt="" >
                                <a href="#" class="fas fa-heart"></a>
                                
                            </div>
                            <div class="content">
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                                <h3>Delicious Food</h3>
                                <p>Milk shake drinks/ Coketail summer sun fruit pineapple</p>
                                <span class="price">$18.66</span>
                                <a class="cart-btn btn cart" id="Add to Cart">Add to Cart</a>

                
                                </div>
                            </div>
                            <div class="box">
                                <div class="image">
                                    <img src="Food Pictures/pizzaF1.jpg" width="600" height="430" alt="" >
                                    <a href="#" class="fas fa-heart"></a>
                                    
                                </div>
                                <div class="content">
                                    <div class="stars">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                    </div>
                                    <h3>Delicious Food</h3>
                                    <p>Milk shake drinks/ Coketail summer sun fruit pineapple</p>
                                    <span class="price">$18.66</span>
                                    <a class="cart-btn btn cart" id="Add to Cart">Add to Cart</a>

                    
                                    </div>
                                </div>
                  </div>

</section>

<section class="restaurant" id="restaurant" >
    <h3 class="sub-heading">Restaurants</h3>
    <h1 class="heading">The Most Rated Restaurants</h1>

        <div class="recent-grid">
    
        <div class="projects">
            <div class="card">
               
                <div class="card-body">
                   <div class="table-responsive">
                    <table width="100%" >
                        <thead>
                        <tr>
                            
                            <td>Restaurants</td>
                            <td>Foods Available</td>
                            <td>Order</td>
                            <td> Location</td>
                            <td>Contact</td>
                            <td></td>


                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td> <div class="info">
                                <img src="Food Pictures/fruits-vegetables.jpg" 
                                  width="40px" height="40px" alt="">
                                <div>Rhudan Foods and Services</td>
                            <td> Banku with Tilapia</td>
                            <td>152</td>
                            <td>Tema Com 7</td>
                            <td> 026 365 2457 </td>
                            <td> <a href="RestaurantHome/rhudan.php" class="get-started-btn">veiw</a> 
                            </td>

                                                                      
                        </tr>
                        <tr>
                            <td><div class="info">
                                <img src="Food Pictures/fruits-vegetables.jpg" 
                                  width="40px" height="40px" alt="">
                                <div>Rhudan Foods and Services</td>
                            <td>Fufu and Banku</td>
                            <td>172</td>
                            <td>Dome</td>
                            <td> 026 365 2457 </td>
                            <td> <a href="RestaurantHome/rhudan.php" class="get-started-btn">veiw</a> 
                            </td>


                        </tr>
                        <tr>
                            <td><div class="info">
                                <img src="Food Pictures/fruits-vegetables.jpg" 
                                  width="40px" height="40px" alt="">
                                <div>Rhudan Foods and Services</td>
                            <td>Jollof Rice</td>
                            <td>12</td>
                            <td>Sekondi</td>
                            <td> 026 365 2457 </td>
                            <td> <a href="RestaurantHome/rhudan.php" class="get-started-btn">veiw</a> 
                            </td>


                        </tr>
                    </tbody>
                    <tbody>
                        <tr>
                            <td><div class="info">
                                <img src="Food Pictures/fruits-vegetables.jpg" 
                                  width="40px" height="40px" alt="">
                                <div>Rhudan Foods and Services</td>
                            <td>All local Food</td>
                            <td>34</td>
                            <td>Accra</td>
                            <td> 026 365 2457 </td>
                            <td> <a href="RestaurantHome/rhudan.php" class="get-started-btn">veiw</a> 
                            </td>


                        </tr>
                        <tr>
                            <td><div class="info">
                                <img src="Food Pictures/fruits-vegetables.jpg" 
                                  width="40px" height="40px" alt="">
                                <div>Rhudan Foods and Services</td>
                            <td> Banku with Tilapia</td>
                            <td>46</td>
                            <td>Accra</td>
                            <td> 026 365 2457 </td>
                            <td> <a href="RestaurantHome/rhudan.php" class="get-started-btn">veiw</a> 
                            </td>


                        </tr>
                        <tr>
                            <td><div class="info">
                                <img src="Food Pictures/fruits-vegetables.jpg" 
                                  width="40px" height="40px" alt="">
                                <div>Rhudan Foods and Services</td>
                            <td>Beans with Plantain</td>
                            <td>112</td>
                            <td>Takoradi</td>
                            <td> 026 365 2457 </td>
                            <td> <a href="RestaurantHome/rhudan.php" class="get-started-btn">veiw</a> 
                            </td>


                        </tr>
                    </tbody>
                    <tbody>
                        <tr>
                            <td><div class="info">
                                <img src="Food Pictures/fruits-vegetables.jpg" 
                                  width="40px" height="40px" alt="">
                                <div>Rhudan Foods and Services</td>
                            <td>All local Food</td>
                            <td>34</td>
                            <td>Accra</td>
                            <td> 026 365 2457 </td>
                            <td> <a href="RestaurantHome/rhudan.php" class="get-started-btn">veiw</a> 
                            </td>


                        </tr>
                        <tr>
                            <td><div class="info">
                                <img src="Food Pictures/fruits-vegetables.jpg" 
                                  width="40px" height="40px" alt="">
                                <div>Rhudan Foods and Services</td>
                            <td> Banku with Tilapia</td>
                            <td>46</td>
                            <td>Accra</td>
                            <td> 026 365 2457 </td>
                            <td> <a href="RestaurantHome/rhudan.php" class="get-started-btn">veiw</a> 
                            </td>


                        </tr>
                        <tr>
                            <td><div class="info">
                                <img src="Food Pictures/fruits-vegetables.jpg" 
                                  width="40px" height="40px" alt="">
                                <div>Rhudan Foods and Services</td>
                            <td>Beans with Plantain</td>
                            <td>112</td>
                            <td>Takoradi</td>
                            <td> 026 365 2457 </td>
                            <td> <a href="RestaurantHome/rhudan.php" class="get-started-btn">veiw</a> 
                            </td>


                        </tr>
                    </tbody>
                
                    </table>
                   </div>
                </div>
            </div>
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

<section class="order" id="order">
    <h3 class="sub-heading">Order Now!</h3>
    <h1 class="heading">Free and Fast</h1>

    <form action="../config/connectorder.php" method="POST" enctype="multipart/form-data">

        <div class="inputBox">
            <div class="input">
                <span>Your name</span>
                <input type="text" name="name" placeholder="Enter your name" >
            </div>
                <div class="input">
                    <span>Your number</span>
                    <input type="text" name="number" placeholder="Enter your number" >
                    
                </div>
            <div class="inputBox">
                    <div class="input">
                        <span>Payment method</span>
                        <input type="text" name="payment" placeholder="Enter your payment method" >
                    </div>
                        <div class="input">
                            <span>Region</span>
                            <input type="text" name="region" placeholder="Add region" >
                            
                        </div>
                        
                        <div class="inputBox">
                            <div class="input">
                                <span>Quantity</span>
                                <input type="text" name="quantity" placeholder="How many orders" >
                            </div>
                                <div class="input">
                                    <span>Date and Time</span>
                                    <input type="datetime-local" name="date">
                                 </div>
                                 <div class="inputBox">
                                    <div class="input">
                                        <span>Your address</span>
                                    <textarea name="address" placeholder="Enter your address" id="" cols="42" rows="10"></textarea>       
                                    </div>
                                        <div class="input">
                                            <span>Your message</span>
                                            <textarea name="message" placeholder="Enter your message" id="" cols="42" rows="10"></textarea>       
                                            
                                        </div>
                                    
                                    <div>
                                    <button type="submit" class="btn" name="order-btn">order now</button>


                                    </div>
                                </div>
                            </div>

    </form>
</section>
<section class="footer">
    <div class="box-container">
        <div class="box">
            <h3>Locations</h3>
            <a href="RestaurantHome/rhudan.php">Takoradi</a>
            <a href="#">Cape Coast</a>
            <a href="#">Accra</a>
            <a href="#">Kumasi</a>
            <a href="#">Volta </a>
        </div>
        <div class="box">
            <h3>Quick Links</h3>
            <a href="#home">Home</a>
            <a href="#dishes">Dishes </a>
            <a href="#about">About</a>
            <a href="#menu">Menu</a>
            <a href="#review">Review </a>
            <a href="#order">Order</a>
        </div>
        <div class="box">
            <h3>Follow Us</h3>
            <a href="www.facebook.com">Facebook</a>
            <a href="www.twitter.com">Twitter</a>
            <a href="www.instagram.com">Instagram</a>
        </div>
<div class="credit">copyright @ 2023 by <span>Jamal Siraj</span> </div>
    </div>
</section>











<script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>


<script src="javascript/paymentcart.js"></script>
<script src="javascript/cart.js"></script>

<script src="javascript/script.js"></script>


<script>
    
    <?php 
        if(isset($_SESSION['message'])) 
        { 
            ?>
            alertify.dialog('alert').set({transition:'slide',message: 'Welcome'}).show(); 

                        //get the closable setting value.
            var closable = alertify.alert().setting('closable');
            //grab the dialog instance using its parameter-less constructor then set multiple settings at once.
            alertify.alert()
            .setting({
                'label':'Agree',
                'message': 'This dialog is : ' + (closable ? ' ' : ' not ') + 'closable.' ,
                'onok': function(){ alertify.success('Great');}
            }).show();

            <?php 
        }

        
    ?>
  
  
</script>

</body>
</html>