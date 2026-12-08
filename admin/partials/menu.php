<?php 

    require_once __DIR__.'/../../config/constants.php'; 
    require __DIR__.'/login-check.php';

?>


<!doctype html><html lang="en">
    <head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
        <title>ChipChaat Admin</title>
        
        <link rel="stylesheet" href=
    "https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css"
            integrity=
    "sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk"
            crossorigin="anonymous"> 
     
        
    <link rel="stylesheet" href="../css/admin.css"></head>
    
    <body>
        <!-- Menu Section Starts -->
        <div class="menu text-center">
            <div class="wrapper">
                <a class="admin-brand" href="index.php">ChipChaat<span> / Admin</span></a><ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="manage-users.php">Users</a></li>
                    <li><a href="manage-category.php">Category</a></li>
                    <li><a href="manage-food.php">Food</a></li>
                    <li><a href="manage-order.php">Order</a></li>
                    <li><a href="update-admin.php">Profile</a></li><li><a href="update-password.php">Password</a></li><li><a href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
        <!-- Menu Section Ends -->