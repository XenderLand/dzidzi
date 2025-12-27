<?php

session_start();
include("connect.php");
include("../functions/myfunctions.php");


if(isset($_POST['update-profile-btn']))
{
$Restaurant = $_POST["Restaurant"];
$Branches = $_POST['Branches'];
$Profile = $_FILES['Profile']['name'];
$Address = $_POST['Address'];
$City = $_POST['City'];
$Region = $_POST['Region'];
$Available = $_POST['Available'];
$Hours = $_POST['Hours'];

$path = "../uploads";
$Profile_ext = pathinfo($Profile,PATHINFO_EXTENSION);
$filename = time(). '.'.$Profile_ext;


$cate_query="INSERT INTO restaurantProfile (Restaurant ,Branches, Profile, Address, 
city, region, Available, Hours)
VALUES ('$Restaurant', '$Branches', '$Profile',
 '$Address', '$City', '$Region', '$Available', '$Hours')";

$cate_query_run = mysqli_query($con, $cate_query);

if($cate_query_run)
{
    move_uploaded_file($_FILES["Profile"]['tmp_name'], $path.'/'.$filename);

    redirect("../RestaurantAdmin/account.php","Profile Updayed Successfully");


}
else
{
    redirect("../RestaurantAdmin/account.php","Something Went Wrong");
}


}






?> 