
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
    <meta name="viewport" content="width=device-width, initial-scale=1,maximum-scale=1">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>DziDzi Shop</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" rel="stylesheet">      
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" >


    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link rel="stylesheet" href="../css/admin.css">
    
</head>
<body>
        <input type="checkbox" id="nav-toggle">
        
        <div class="sidebar">
            
            <div class="sidebar-brand">
                <h2><span class="fas fa-utensils" ></span> <span>DziDzi</span> 
                </h2>
            </div>
            <div class="sidebar-menu">
                <ul>
                   
                    <li>

                        <a href="admin.php"><span class="las la-igloo"></span>   
                            <span>Dashboard</span></a>
                     
                    </li>
                    <li>
                        <a href="customers.php" ><span class="las la-users"></span>    
                            <span>Customers</span></a>
                      
                    </li>
                    <li>
                        <a href="orderX.php" ><span class="las la-shopping-bag"></span>    
                            <span>Orders</span></a>

                    </li>
                   
                     <li>
                        <a href="resto.php"  class="active"><span class="las la-home"></span>    
                            <span>Restaurants</span></a>      
                    </li>
                   
                    <li>
                        <a href="account.php"><span class="las la-receipt"></span>    
                            <span>Accounts</span></a>
                        
                    </li>
                    <li>
                        <a href="index.php"><span class="las la-door-closed"></span>    
                            <span>Logout</span></a>
                        
                    </li>
                </ul>

            </div>
        </div>
        <div class="main-content">
            <header>
                <h2>
                    <label for="nav-toggle">
                        <span class="las la-arrows-alt"></span>
                    </label>
                    Dashboard
                </h2>

                <div class="search-wrapper">
                    <ion-icon name="search"></ion-icon>
                    <input type="search" placeholder="Search here"> 

                </div>
                <div class="user-wrapper">
                    <img src="Food Pictures/yam.jpg" width="40px" height="40px" alt="">
                    <h4>GOD IS LOVE</h4>
                    <small>Admin</small>

            </div>

            </header>

            
            <main>

                <div class="cards">
                    
                       

                      <div class="card-single">
                          <div>
                          <h2>218</h2>
                          <span>Customers</span>
                     </div>
                    <div>
                    <ion-icon name="bag-handle"></ion-icon>
                     </div>
                     </div>



                     <div class="card-single">
                    <div>
                 <h2>218</h2>
                     <span>Orders</span>
                    </div>
                 <div>
                  <ion-icon name="restaurant"></ion-icon> 
                    </div>
                     </div>



                     <div class="card-single">
                          <div>
                             <h2>45</h2>
                             <span>Restaurants</span>
                         </div>  
                            <div>
                             <ion-icon name="people"></ion-icon> 
                          </div>
                     </div>


                    <div class="card-single"> 
                         <div>
                             <h2>Gh$ 6,254,26</h2>
                              <span>Income</span>
                         </div>
                         <div>
                             <ion-icon name="card"></ion-icon>
                         </div>
                   </div>
                </div>


     <!--           <div class="recent-grid">
                    <div class="projects">
                        <div class="card">
                            <div class="card-header">
                                <h3>Restaurants</h3>
                              
                            </div>
                            <div class="card-body">
                               <div class="table-responsive">
                                <table width="100%" >
                                    <thead>
                                    <tr>
                                        <td>Restaurant</td>
                                        <td>Foods Available</td>
                                        <td>Order</td>
                                        <td> Location</td>
                                        <td>Contact</td>

                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td> Banku with Tilapia</td>
                                        <td>152</td>
                                        <td>Tema Com 7</td>
                                        <td> 026 365 2457 </td>
                                                                                  
                                    </tr>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td>Fufu and Banku</td>
                                        <td>172</td>
                                        <td>Dome</td>
                                        <td> 026 365 2457 </td>

                                    </tr>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td>Jollof Rice</td>
                                        <td>12</td>
                                        <td>Sekondi</td>
                                        <td> 026 365 2457 </td>

                                    </tr>
                                </tbody>
                                <tbody>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td>All local Food</td>
                                        <td>34</td>
                                        <td>Accra</td>
                                        <td> 026 365 2457 </td>

                                    </tr>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td> Banku with Tilapia</td>
                                        <td>46</td>
                                        <td>Accra</td>
                                        <td> 026 365 2457 </td>

                                    </tr>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td>Beans with Plantain</td>
                                        <td>112</td>
                                        <td>Takoradi</td>
                                        <td> 026 365 2457 </td>

                                    </tr>
                                </tbody>
                                <tbody>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td>All local Food</td>
                                        <td>34</td>
                                        <td>Accra</td>
                                        <td> 026 365 2457 </td>

                                    </tr>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td> Banku with Tilapia</td>
                                        <td>46</td>
                                        <td>Accra</td>
                                        <td> 026 365 2457 </td>

                                    </tr>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td>Beans with Plantain</td>
                                        <td>112</td>
                                        <td>Takoradi</td>
                                        <td> 026 365 2457 </td>

                                    </tr>
                                </tbody>
                                <tbody>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td>All local Food</td>
                                        <td>34</td>
                                        <td>Accra</td>
                                        <td> 026 365 2457 </td>

                                    </tr>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td> Banku with Tilapia</td>
                                        <td>46</td>
                                        <td>Accra</td>
                                        <td> 026 365 2457 </td>

                                    </tr>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td>Beans with Plantain</td>
                                        <td>112</td>
                                        <td>Takoradi</td>
                                        <td> 026 365 2457 </td>

                                    </tr>
                                </tbody>
                                </table>
                               </div>
                            </div>
                        </div>

                    </div>
                    <div class="Customers">
                        <div class="card">
                            <div class="card-header">
                                <h3>Restaurant Managers</h3>
                               
                            </div>

                            <div class="card-body">
                                <div class="customer">
                                      <div class="info">
                                         <img src="Food Pictures/fruits-vegetables.jpg" 
                                           width="40px" height="40px" alt="">
                                         <div>
                                             <h4>Grace Ansah</h4>
                                                <small>Rhudan Foods and Services</small>
                                         </div>
                                      </div>
                                <div class="contact">
                                    <span class="las la-user-circle"></span>
                                    <span class="las la-comment"></span>
                                    <span class="las la-phone"></span>

                                </div> 
                               </div>
                               
                               <div class="customer">
                                <div class="info">
                                   <img src="Food Pictures/fruits-vegetables.jpg" 
                                     width="40px" height="40px" alt="">
                                   <div>
                                       <h4>Grace Ansah</h4>
                                       <small>Peace And Love Chop Bar</small>
                                    </div>
                                </div>
                          <div class="contact">
                              <span class="las la-user-circle"></span>
                              <span class="las la-comment"></span>
                              <span class="las la-phone"></span>

                          </div> 
                         </div>
                         <div class="customer">
                            <div class="info">
                               <img src="Food Pictures/fruits-vegetables.jpg" 
                                 width="40px" height="40px" alt="">
                               <div>
                                   <h4>Grace Ansah</h4>
                                      <small>DziDzi Food Joint</small>
                               </div>
                            </div>
                      <div class="contact">
                          <span class="las la-user-circle"></span>
                          <span class="las la-comment"></span>
                          <span class="las la-phone"></span>

                      </div> 
                     </div>
                     <div class="customer">
                        <div class="info">
                           <img src="Food Pictures/fruits-vegetables.jpg" 
                             width="40px" height="40px" alt="">
                           <div>
                               <h4>Grace Ansah</h4>
                                  <small>Banku Cafe</small>
                           </div>
                        </div>
                  <div class="contact">
                      <span class="las la-user-circle"></span>
                      <span class="las la-comment"></span>
                      <span class="las la-phone"></span>

                  </div> 
                 </div>
                 <div class="customer">
                    <div class="info">
                       <img src="Food Pictures/fruits-vegetables.jpg" 
                         width="40px" height="40px" alt="">
                       <div>
                           <h4>Grace Ansah</h4>
                              <small>CEO Expert</small>
                       </div>
                    </div>
              <div class="contact">
                  <span class="las la-user-circle"></span>
                  <span class="las la-comment"></span>
                  <span class="las la-phone"></span>

              </div> 
             </div>
             <div class="customer">
                <div class="info">
                   <img src="Food Pictures/fruits-vegetables.jpg" 
                     width="40px" height="40px" alt="">
                   <div>
                       <h4>Grace Ansah</h4>
                          <small>CEO Expert</small>
                   </div>
                </div>
          <div class="contact">
              <span class="las la-user-circle"></span>
              <span class="las la-comment"></span>
              <span class="las la-phone"></span>

          </div> 
         </div>
         <div class="customer">
            <div class="info">
               <img src="Food Pictures/fruits-vegetables.jpg" 
                 width="40px" height="40px" alt="">
               <div>
                   <h4>Grace Ansah</h4>
                      <small>CEO Expert</small>
               </div>
            </div>
      <div class="contact">
          <span class="las la-user-circle"></span>
          <span class="las la-comment"></span>
          <span class="las la-phone"></span>

      </div> 
     </div>


                            </div>

                      </div>

                    </div>
                </div>
            </main>




        </div>



-->
<!--

<section class="menu" id="menu">
    <h3 class="sub-heading">Menu</h3>
    <h1 class="heading">Foods Available</h1>

    <div class="box-container">

        <div class="box">
            <div class="image">
                <img src="Food Pictures/milk-shake-3840x2160-drinks-cocktail-summer-sun-fruit-pineapple-431.jpg" width="300" height="230" alt="" >
                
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
                <a href="login.html" class="btn">Add to Cart</a>
                <span class="price">$18.66</span>

                </div>
            </div>
            <div class="box">
                <div class="image">
                    <img src="Food Pictures/pizzaF1.jpg" width="400" height="270" alt="" >
                    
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
                    <a href="login.html" class="btn">Add to Cart</a>
                    <span class="price">$18.66</span>
    
                    </div>
                </div>
                <div class="box">
                    <div class="image">
                        <img src="Food Pictures/victoria-shes-UC0HZdUitWY-unsplash.jpg" width="500" height="380" alt="" >
                        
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
                        <a href="login.html" class="btn">Add to Cart</a>
                        <span class="price">$18.66</span>
        
                        </div>
                    </div>
                    <div class="box">
                        <div class="image">
                            <img src="Food Pictures/victoria-shes-UC0HZdUitWY-unsplash.jpg" width="500" height="380" alt="" >
                            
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
                                    <a href="login.html" class="btn">Add to Cart</a>
                                    <span class="price">$18.66</span>
                             </div>
                         </div>
                         <div class="box">
                            <div class="image">
                                <img src="Food Pictures/milk-shake-3840x2160-drinks-cocktail-summer-sun-fruit-pineapple-431.jpg" width="600" height="430" alt="" >
                                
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
                                <a href="login.html" class="btn">Add to Cart</a>
                                <span class="price">$18.66</span>
                
                                </div>
                            </div>
                            <div class="box">
                                <div class="image">
                                    <img src="Food Pictures/pizzaF1.jpg" width="600" height="430" alt="" >
                                    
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
                                    <a href="login.html" class="btn">Add to Cart</a>
                                    <span class="price">$18.66</span>
                    
                                    </div>
                                </div>
                                <div class="box">
                                    <div class="image">
                                        <img src="Food Pictures/milk-shake-3840x2160-drinks-cocktail-summer-sun-fruit-pineapple-431.jpg" width="300" height="230" alt="" >
                                        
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
                                        <a href="login.html" class="btn">Add to Cart</a>
                                        <span class="price">$18.66</span>
                        
                                        </div>
                                    </div>
                                    <div class="box">
                                        <div class="image">
                                            <img src="Food Pictures/pizzaF1.jpg" width="400" height="270" alt="" >
                                            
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
                                            <a href="login.html" class="btn">Add to Cart</a>
                                            <span class="price">$18.66</span>
                            
                                            </div>
                                        </div>
                                        <div class="box">
                                            <div class="image">
                                                <img src="Food Pictures/victoria-shes-UC0HZdUitWY-unsplash.jpg" width="500" height="380" alt="" >
                                                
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
                                                <a href="login.html" class="btn">Add to Cart</a>
                                                <span class="price">$18.66</span>
                                
                                                </div>
                  </div>
                  <div class="box">
              <div class="image">
             <img src="Food Pictures/milk-shake-3840x2160-drinks-cocktail-summer-sun-fruit-pineapple-431.jpg" width="300" height="230" alt="" >
                                                   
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
                        <a href="login.html" class="btn">Add to Cart</a>
                       <span class="price">$18.66</span>
                                   
                           </div>
                         </div>
                           <div class="box">
                            <div class="image">
                   <img src="Food Pictures/pizzaF1.jpg" width="400" height="270" alt="" >
                                                       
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
                              <a href="login.html" class="btn">Add to Cart</a>
                        <span class="price">$18.66</span>
                          
                                  </div>
                           </div>
                        <div class="box">
                         <div class="image">
                          <img src="Food Pictures/victoria-shes-UC0HZdUitWY-unsplash.jpg" width="500" height="380" alt="" >
                                                           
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
                                                <a href="login.html" class="btn">Add to Cart</a>
                                               <span class="price">$18.66</span>
                                        
                                           </div>
                                                        </div>
                  </div>

</section>          -->


         <div class="recent-grid">
        
                    <div class="projects">
                        <div class="card">
                            <div class="card-header">
                                <h3>Restaurants</h3>
                              
                            </div>
                            <div class="card-body">
                               <div class="table-responsive">
                                <table width="100%" >
                                    <thead>
                                    <tr>
                                        <td>Restaurant</td>
                                        <td>Foods Available</td>
                                        <td>Order</td>
                                        <td> Location</td>
                                        <td>Contact</td>

                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td> Banku with Tilapia</td>
                                        <td>152</td>
                                        <td>Tema Com 7</td>
                                        <td> 026 365 2457 </td>
                                                                                  
                                    </tr>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td>Fufu and Banku</td>
                                        <td>172</td>
                                        <td>Dome</td>
                                        <td> 026 365 2457 </td>

                                    </tr>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td>Jollof Rice</td>
                                        <td>12</td>
                                        <td>Sekondi</td>
                                        <td> 026 365 2457 </td>

                                    </tr>
                                </tbody>
                                <tbody>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td>All local Food</td>
                                        <td>34</td>
                                        <td>Accra</td>
                                        <td> 026 365 2457 </td>

                                    </tr>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td> Banku with Tilapia</td>
                                        <td>46</td>
                                        <td>Accra</td>
                                        <td> 026 365 2457 </td>

                                    </tr>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td>Beans with Plantain</td>
                                        <td>112</td>
                                        <td>Takoradi</td>
                                        <td> 026 365 2457 </td>

                                    </tr>
                                </tbody>
                                <tbody>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td>All local Food</td>
                                        <td>34</td>
                                        <td>Accra</td>
                                        <td> 026 365 2457 </td>

                                    </tr>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td> Banku with Tilapia</td>
                                        <td>46</td>
                                        <td>Accra</td>
                                        <td> 026 365 2457 </td>

                                    </tr>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td>Beans with Plantain</td>
                                        <td>112</td>
                                        <td>Takoradi</td>
                                        <td> 026 365 2457 </td>

                                    </tr>
                                </tbody>
                                <tbody>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td>All local Food</td>
                                        <td>34</td>
                                        <td>Accra</td>
                                        <td> 026 365 2457 </td>

                                    </tr>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td> Banku with Tilapia</td>
                                        <td>46</td>
                                        <td>Accra</td>
                                        <td> 026 365 2457 </td>

                                    </tr>
                                    <tr>
                                        <td>Rhudan Foods and Services</td>
                                        <td>Beans with Plantain</td>
                                        <td>112</td>
                                        <td>Takoradi</td>
                                        <td> 026 365 2457 </td>

                                    </tr>
                                </tbody>
                                </table>
                               </div>
                            </div>
                        </div>

                    </div>

                    
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js" ></script>


        <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

       


<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

<script src="../javascript/script.js"></script>


</body>
</html>