
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DziDzi</title>

    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css" rel="stylesheet"> 
        <link rel="stylesheet" href="css/style1.css">
        <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>
        <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/bootstrap.min.css"/>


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
        <form method="get" action="search.php">
            <label for="search-input"></label>
            <input type="text" placeholder="search here..." name="query" id="search-input">
            <button type="submit">Search</button>
        
        <div class="start">
              <a href="login.php" class="get-started-btn">Login</a> 
       </div>
    
            

        <div class="icons">
            <i class="fas fa-bars" id="menu-bars"></i>
    
            </div>
        
    </header>
    
    <form action="" id="search-form">
        <input type="search" placeholder="search here..." name="" id="search-box">
        <label for="search-box" class="fas fa-search"></label>
        <i class="fas fa-times" id="close" ></i>
    </form>
    





    
<section>
         <div class="log1-container">

             <div class="log-box">
            
                <div class="form-value">
                    <form action="config/connectsignup.php" method="POST" enctype="multipart/form-data">
                        <h2>Register</h2>
                        <div class="inputbox">
                            <ion-icon name="person"></ion-icon>
                            <input type="text" required  name="name" class="form-control" >
                            <label for="">Name</label>

                        </div>
                        
                        <div class="inputbox">
                            <ion-icon name="mail-outline"></ion-icon>
                            <input type="text" required  name="email" class="form-control" >
                            <label for=""> Email</label>
                        </div>
                        <div class="inputbox">
                            <ion-icon name="call-outline"></ion-icon>
                            <input type="text" required  name="number" class="form-control" >
                            <label for=""> Phone Number</label>
                        </div>
                        
                        <div class="inputbox">
                            <ion-icon name="lock-closed-outline"></ion-icon>
                            <input type="text" required  name="password" class="form-control" >
                            <label for=""> Password</label>
                        </div>
                        
                        <button type="submit" class="form-control" name="register-btn">Signup</button>

                    
                    </form>

                </div>
            </div>
         </div>
</section>





<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
<script src="javascript/script.js"></script>

<script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
<!--
<script>
    <?php 
        if(isset($_SESSION['message'])) 
        { 
            ?>
                alertify.alert('<?= $_SESSION['message']; ?>').set('resizable', false);            
            <?php 
            unset($_SESSION['message']);
        }
    ?>
  
</script>
    -->
</body>
</html>