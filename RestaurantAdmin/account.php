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
                        <a href="resto.php" ><span class="las la-home"></span>    
                            <span>Restaurants</span></a>      
                    </li>
                   
                    <li>
                        <a href="account.php" class="active"><span class="las la-receipt"></span>    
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
        <section>
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                            <h1 class="heading">Edit Account </h1>


                            </div>
                            <div class="card-body">
                                <form action="../config/post.php" method="POST" enctype="multipart/form-data">

                                    <div class="row">
                                    <div class="col-md-6">
                                         <label for="">Restaurant Name</label>
                                         <input type="text" name="Restaurant" class="form-control" placeholder="Restaurant">
                                    </div>
                                    <div class="col-md-6">
                                         <label for="">Branches</label>
                                            <select name="Branches" class="form-control">
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                
                                           </select>                                         
                                        </div>
                                        <div class="col-md-12">
                                            <label for="">Upload Profile</label>
                                            <input type="file" name="Profile" class="form-control" placeholder="Profile">
                                        </div>
                                         <div class="col-md-12">
                                            <label for="">Address </label>
                                            <input type="text" name="Address" class="form-control" placeholder="Address">
                                         </div>
                                         <div class="col-md-6">
                                         <label for=""> City</label>
                                         <input type="text" name="City" class="form-control" placeholder="City">
                                    </div>
                                    <div class="col-md-6">
                                         <label for="">Region</label>
                                                <select name="Region" class="form-control">
                                                    <option value="Accra">Accra</option>
                                                    <option value="Cape Coast">Cape Coast</option>
                                                    <option value="Takoradi">Takoradi</option>
                                                    <option value="Kumasi">Kumasi</option>
                                                    <option value="Ho">Ho</option>
                                                    <option value="Tamale">Tamale</option>
                                                </select>             
                                        </div>
                                        <div class="col-md-6">
                                         <label for="">Available </label>
                                         <input type="text" name="Available" class="form-control" placeholder="Local Dishes/Cakes..">
                                    </div>
                                    <div class="col-md-6">
                                         <label for="">Working Hours</label>
                                            <select name="Hours" class="form-control">
                                                <option value="Mon-Fri">Mon-Fri</option>
                                                <option value="Mon-Sat">Mon-Sat </option>
                                                <option value="Weekends">Weekends </option>
                                                <option value="Everyday">Everyday 24/7</option>
                                            
                                            </select>                                      
                                        </div>
                                        <div class="col-md-12">
                                              <button type="submit" class="btn btn-primary" name="update-profile-btn">Update</button>

                                        </div>
                                      </div>

                                     </div>
                                </form>
                               
                            </div>
                        </div>
                    </div>

                </div>
            
    
        <div class="recent-grid">
                    <div class="projects">
                        <div class="card">
                            <div class="card-header">
                                <h3>Income</h3>
                              
                            </div>
                            <div class="card-body">
                               <div class="table-responsive">
                                <table width="100%" >
                                    <thead>
                                    <tr>
                                        <td>Restaurant</td>
                                        <td>Foods </td>
                                        <td>Price</td>
                                        <td> Delivery Fee</td>
                                        <td>Payment Method</td>

                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Rhudan Catering Services</td>
                                        <td> Banku with Tilapia</td>
                                        <td>Gh$80.00</td>
                                        <td>Gh$5</td>
                                        <td> MTN Mobile Money </td>
                                                                                  
                                    </tr>
                                    <tr>
                                        <td>Rhudan Catering Services</td>
                                        <td>Fufu and Banku</td>
                                        <td>Gh$80.00</td>
                                        <td>Gh$5</td>
                                        <td> Credit Card </td>

                                    </tr>
                                    <tr>
                                        <td>Rhudan Catering Services</td>
                                        <td>Jollof Rice</td>
                                        <td>Gh$80.00</td>
                                        <td>Free</td>
                                        <td> MTN Mobile Money </td>

                                    </tr>
                                </tbody>
                                <tbody>
                                    <tr>
                                        <td>Rhudan Catering Services</td>
                                        <td>All local Food</td>
                                        <td>Gh$80.00</td>
                                        <td>Free</td>
                                        <td> MTN Mobile Money </td>

                                    </tr>
                                    <tr>
                                        <td>Rhudan Catering Services</td>
                                        <td> Banku with Tilapia</td>
                                        <td>Gh$80.00</td>
                                        <td>Gh$5</td>
                                        <td> Credit Card </td>

                                    </tr>
                                    <tr>
                                        <td>Rhudan Catering Services</td>
                                        <td>Beans with Plantain</td>
                                        <td>Gh$80.00</td>
                                        <td>Free</td>
                                        <td> Vodafone Cash </td>

                                    </tr>
                                </tbody>
                                <tbody>
                                    <tr>
                                        <td>Rhudan Catering Services</td>
                                        <td>All local Food</td>
                                        <td>Gh$80.00</td>
                                        <td>Free</td>
                                        <td> Airtel Money </td>

                                    </tr>
                                    <tr>
                                        <td>Rhudan Catering Services</td>
                                        <td> Banku with Tilapia</td>
                                        <td>Gh$80.00</td>
                                        <td>Free</td>
                                        <td> MTN Mobile Money </td>

                                    </tr>
                                    <tr>
                                        <td>Rhudan Catering Services</td>
                                        <td>Beans with Plantain</td>
                                        <td>Gh$80.00</td>
                                        <td>Free</td>
                                        <td> Airtel Money </td>

                                    </tr>
                                </tbody>
                                <tbody>
                                    <tr>
                                        <td>Rhudan Catering Services</td>
                                        <td>All local Food</td>
                                        <td>Gh$80.00</td>
                                        <td>Free</td>
                                        <td> Credit Card </td>

                                    </tr>
                                    <tr>
                                        <td>Rhudan Catering Services</td>
                                        <td> Banku with Tilapia</td>
                                        <td>Gh$80.00</td>
                                        <td>Free</td>
                                        <td> Credit Card </td>

                                    </tr>
                                    <tr>
                                        <td>Rhudan Catering Services</td>
                                        <td>Beans with Plantain</td>
                                        <td>Gh$80.00</td>
                                        <td>Gh$5</td>
                                        <td> Airtel Money </td>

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
                                <h3>

                                    Income
                                </h3>
                               
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                 <table width="100%" >
                                     <thead>
                                     <tr>
                                        
                                         <td>Date</td>
                                         <td>Time</td>
                                        
                                     </tr>
                                 </thead>
                                 <tbody>
                                    <tr>
                                        
                                        <td>03/11/2023</td>
                                        <td> 09:45 AM </td>
                                                                                  
                                    </tr>
                                    <tr>
                                        <td>03/11/2023</td>
                                        <td> 09:45 AM </td>

                                    </tr>
                                    <tr>
                                        <td>03/11/2023</td>
                                        <td> 09:45 AM </td>

                                    </tr>
                                </tbody>
                                <tbody>
                                    <tr>
                                        <td>03/11/2023</td>
                                        <td> 09:45 AM </td>

                                    </tr>
                                    <tr>
                                        <td>03/11/2023</td>
                                        <td> 09:45 AM </td>
                                    </tr>
                                    <tr>
                                        <td>03/11/2023</td>
                                        <td> 09:45 AM </td>

                                    </tr>
                                </tbody>
                                <tbody>
                                    <tr>
                                        
                                        <td>03/11/2023</td>
                                        <td> 09:45 AM </td>
                                                                                  
                                    </tr>
                                    <tr>
                                        <td>03/11/2023</td>
                                        <td> 09:45 AM </td>

                                    </tr>
                                    <tr>
                                        <td>03/11/2023</td>
                                        <td> 09:45 AM </td>

                                    </tr>
                                </tbody>
                                <tbody>
                                    <tr>
                                        
                                        <td>03/11/2023</td>
                                        <td> 09:45 AM </td>
                                                                                  
                                    </tr>
                                    <tr>
                                        <td>03/11/2023</td>
                                        <td> 09:45 AM </td>

                                    </tr>
                                    <tr>
                                        <td>03/11/2023</td>
                                        <td> 09:45 AM </td>

                                    </tr>
                                </tbody>
                               
                                    
                                        </div>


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