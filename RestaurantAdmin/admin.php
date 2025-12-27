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

                        <a href="admin.php" class="active"><span class="las la-igloo"></span>   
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
                        <a href="resto.php" ><span class="las la-home"></span>    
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
                    <img src="Food Pictures/fufu5.jpg" width="50px" height="50px" alt="">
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
                 <h2>451</h2>
                     <span>Orders</span>
                    </div>
                 <div>
                  <ion-icon name="restaurant"></ion-icon> 
                    </div>
                     </div>



                     <div class="card-single">
                          <div>
                             <h2>19</h2>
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
            
     


<section>
                    <div class="recent-grid">
                        <div class="projects">
                            <div class="card">
                                <div class="card-header">
                                    <h3>Recent Orders</h3>
                                
                                </div>
                                    <div class="card-body">
                                    <div class="table-responsive">
                                    <table width="100%" >
                                        <thead>
                                        <tr>
                                            <td>Name</td>
                                            <td>Restaurant</td>
                                            <td>Payment Method</td>
                                            <td>Order</td>
    
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Fred Frimpong</td>
                                            <td>Rhudan Foods and Services</td>
                                            <td> MTN Mobile Money </td>
                                                                                    
                                            <td>Kasoa</td>
                                        </tr>
                                        <tr>
                                            <td>Fred Frimpong</td>
                                            <td>Rhudan Foods and Services</td>
                                            <td> Credit Card </td>
    
                                            <td>Dome</td>
    
                                        </tr>
                                        <tr>
                                            <td>Fred Frimpong</td>
                                            <td>Rhudan Foods and Services</td>
                                            <td> Vodafone Cash </td>
    
                                            <td>Sekondi</td>
    
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <td>Fred Frimpong</td>
                                            <td>Rhudan Foods and Services</td>
                                            <td> MTN Mobile Money </td>
    
                                            <td>Nima</td>
    
                                        </tr>
                                        <tr>
                                            <td>Fred Frimpong</td>
                                            <td>Rhudan Foods and Services</td>
                                            <td> Dedit Card </td>
    
                                            <td>Accra</td>
    
                                        </tr>
                                        <tr>
                                            <td>Fred Frimpong</td>
                                            <td>Rhudan Foods and Services</td>
                                            <td> Airtel Money </td>
    
                                            <td>Takoradi</td>
    
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <td>Fred Frimpong</td>
                                            <td>Rhudan Foods and Services</td>
                                            <td> MTN Mobile Money </td>
                                                                                    
                                            <td>Kasoa</td>
                                        </tr>
                                        <tr>
                                            <td>Fred Frimpong</td>
                                            <td>Rhudan Foods and Services</td>
                                            <td> Credit Card </td>

                                            <td>Dome</td>

                                        </tr>
                                        <tr>
                                            <td>Fred Frimpong</td>
                                            <td>Rhudan Foods and Services</td>
                                            <td> Vodafone Cash </td>

                                            <td>Sekondi</td>

                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <td>Fred Frimpong</td>
                                            <td>Rhudan Foods and Services</td>
                                            <td> MTN Mobile Money </td>

                                            <td>Nima</td>

                                        </tr>
                                        <tr>
                                            <td>Fred Frimpong</td>
                                            <td>Rhudan Foods and Services</td>
                                            <td> Dedit Card </td>

                                            <td>Accra</td>

                                        </tr>
                                        <tr>
                                            <td>Fred Frimpong</td>
                                            <td>Rhudan Foods and Services</td>
                                            <td> Airtel Money </td>

                                            <td>Takoradi</td>

                                        </tr>
                                    </tbody>
                                    </table>
                                </div>
                                </div>
                                    </div>

                                    <div class="recent-grid">
                        <div class="projects">
                            <div class="card">
                                <div class="card-header">
                                    <h3>Recent Orders</h3>
                                    
                                </div>
                                <div class="card-body">
                                   <div class="table-responsive">
                                    <table width="100%" >
                                        <thead>
                                        <tr>
                                            <td>Food</td>
                                            <td>Restaurant</td>
                                            <td>status</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Jollof Rice</td>
                                            <td>Rhudan Catering Services</td>
                                            <td>
                                                <span class="status purple"></span>
                                                review
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Beans with Plantain</td>
                                            <td>God is Love</td>
                                            <td>
                                                <span class="status pink"></span>
                                                in progress
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Fufu with Palmnut soap</td>
                                            <td>God is Love</td>
                                            <td>
                                                <span class="status orange"></span>
                                                pending
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <td>Indomie</td>
                                            <td>Rhudan Catering Services</td>
                                            <td>
                                                <span class="status purple"></span>
                                                review
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Banku and Tilapia</td>
                                            <td>Banku Cafe</td>
                                            <td>
                                                <span class="status pink"></span>
                                                in progress
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Waakye</td>
                                            <td>Rhudan Catering Services</td>
                                            <td>
                                                <span class="status orange"></span>
                                                pending
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <td>Indomie</td>
                                            <td>Rhudan Catering Services</td>
                                            <td>
                                                <span class="status purple"></span>
                                                review
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Banku and Tilapia</td>
                                            <td>Banku Cafe</td>
                                            <td>
                                                <span class="status pink"></span>
                                                in progress
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Waakye</td>
                                            <td>Rhudan Catering Services</td>
                                            <td>
                                                <span class="status orange"></span>
                                                pending
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tbody>
                                        <tr>
                                            <td>Indomie</td>
                                            <td>Rhudan Catering Services</td>
                                            <td>
                                                <span class="status purple"></span>
                                                review
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Banku and Tilapia</td>
                                            <td>Banku Cafe</td>
                                            <td>
                                                <span class="status pink"></span>
                                                in progress
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Waakye</td>
                                            <td>Rhudan Catering Services</td>
                                            <td>
                                                <span class="status orange"></span>
                                                pending
                                            </td>
                                        </tr>
                                    </tbody>
                                    </table>
                                   </div>
                                </div>
                            </div>
                        </div>
                    </div>
                               </div>
             
                         <div class="Customers">
                          <div class="card">
                            <div class="card-header">
                                <h3>New Customer</h3>
                              
                            </div>

                            <div class="card-body">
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
                      </div>


        </section>


        </main>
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
